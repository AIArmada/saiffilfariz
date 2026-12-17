<?php

declare(strict_types=1);

namespace Tests\Feature;

use AIArmada\CommerceSupport\Middleware\SetExplicitGlobalOwnerContext;
use AIArmada\CommerceSupport\Support\OwnerContext;
use AIArmada\Signals\Features\Ingestion\Api\BrowserConsentCookie;
use AIArmada\Signals\Features\Ingestion\Api\BrowserPropertyResolver;
use AIArmada\Signals\Features\Ingestion\Models\SignalConsent;
use AIArmada\Signals\Features\Ingestion\Models\SignalInbox;
use AIArmada\Signals\Features\Ingestion\Models\TrackedProperty;
use AIArmada\Signals\Features\Reporting\Models\SignalProjectionWork;
use Composer\Autoload\ClassLoader;
use FilesystemIterator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schedule;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Tests\TestCase;

final class CommerceNativeContractTest extends TestCase
{
    use RefreshDatabase;

    public function test_signals_uses_current_native_configuration_and_middleware(): void
    {
        self::assertFalse(config('signals.owner.enabled'));
        self::assertSame('signal_alert_deliveries', config('signals.database.tables.alert_deliveries'));
        self::assertContains('subject_key', config('signals.features.privacy.property_allowlist'));
        self::assertNotContains('subject_identifier', config('signals.features.privacy.property_allowlist'));
        self::assertNotContains('cookie_value', config('signals.features.privacy.property_allowlist'));
        self::assertTrue(config('signals.integrations.browser.interaction_tracking.inline_attributes.enabled'));
        self::assertIsArray(config('signals.ingestion.browser.event_allowlist'));
        self::assertContains(SetExplicitGlobalOwnerContext::class, app('router')->getMiddlewareGroups()['web']);
    }

    public function test_browser_resolves_the_configured_property_in_explicit_global_context(): void
    {
        config(['signals.integrations.browser.enabled' => true]);
        config(['signals.integrations.browser.tracked_property.id' => null]);
        config(['signals.integrations.browser.tracked_property.slug' => 'contract-browser']);
        config(['signals.integrations.browser.tracked_property.auto_create' => true]);

        OwnerContext::withOwner(null, function (): void {
            TrackedProperty::query()->create([
                'name' => 'Unrelated property',
                'slug' => 'contract-unrelated',
                'type' => 'website',
                'timezone' => 'UTC',
                'currency' => 'MYR',
                'is_active' => true,
            ]);
        });

        Route::middleware('web')->get('/commerce-contract/browser', function (): array {
            $property = app(BrowserPropertyResolver::class)->resolve();

            return ['global' => OwnerContext::isExplicitGlobal(), 'property_id' => $property?->id];
        });

        $response = $this->getJson('/commerce-contract/browser')->assertOk()->assertJsonPath('global', true);
        $property = TrackedProperty::query()->where('slug', 'contract-browser')->firstOrFail();

        $response->assertJsonPath('property_id', (string) $property->getKey());
        $this->assertNull($property->owner_type);
        $this->assertNull($property->owner_id);
    }

    public function test_public_analytics_requires_explicit_consent_and_withdrawal_fences_batches(): void
    {
        $this->withoutVite();
        $preferences = route('signals.consent.show');
        $page = route('story');

        $this->get($page)->assertOk()->assertSee($preferences)->assertDontSee('data-signals-tracker', false);
        $this->get($preferences)->assertOk()->assertSee('not allowed');
        $this->post($preferences, ['decision' => 'deny'])->assertRedirect($preferences);
        self::assertSame(0, SignalConsent::query()->count());

        $response = $this->post($preferences, ['decision' => 'allow'])->assertRedirect($preferences);
        $property = TrackedProperty::query()->where('slug', 'saiffilfariz-website')->sole();
        $name = BrowserConsentCookie::nameFor($property->id);
        $cookie = $response->getCookie($name);
        self::assertNotNull($cookie);
        self::assertTrue($cookie->isHttpOnly());
        $grant = SignalConsent::query()->sole();
        self::assertSame(['analytics'], $grant->purposes);

        $this->withCookie($name, $cookie->getValue())->get($preferences)->assertOk()->assertSee('currently allowed');
        $this->get($page)->assertOk()->assertSee('data-signals-tracker', false)->assertDontSee($cookie->getValue(), false);

        $event = ['event_name' => 'custom.site.consent_probe', 'idempotency_key' => 'site-consent-1', 'consent_revision' => $grant->revision()];
        $this->withCredentials()->postJson(route('signals.collect.browser-batch'), ['write_key' => $property->write_key, 'events' => [$event]])
            ->assertAccepted()->assertJsonPath('receipts.0.status', 'pending');

        $this->post($preferences, ['decision' => 'deny'])->assertRedirect($preferences)->assertCookieExpired($name);
        self::assertSame('withdrawn', $grant->fresh()->status);
        self::assertSame('discarded', SignalInbox::query()->sole()->status);
        $this->withCredentials()->postJson(route('signals.collect.browser-batch'), ['write_key' => $property->write_key, 'events' => [[...$event, 'idempotency_key' => 'site-consent-2']]])
            ->assertAccepted()->assertJsonPath('receipts.0.code', 'consent_denied');
        $this->get($page)->assertOk()->assertDontSee('data-signals-tracker', false);
    }

    public function test_tracker_renders_on_public_pages_but_not_admin_pages_with_valid_consent(): void
    {
        $this->withoutVite();
        [, $name, $value] = $this->grantAnalyticsConsent();

        $this->withCookie($name, $value)
            ->get(route('story'))
            ->assertOk()
            ->assertSee('data-signals-tracker', false);

        $this->withCookie($name, $value)
            ->get('/admin/login')
            ->assertOk()
            ->assertDontSee('data-signals-tracker', false);
    }

    public function test_scheduled_processing_moves_inbox_from_pending_to_processed_and_drains_projections(): void
    {
        $this->withoutVite();
        [$property, $name, $value, $grant] = $this->grantAnalyticsConsent();

        $this->artisan('schedule:list')->assertSuccessful();

        $commands = collect(Schedule::events())
            ->map(static fn ($event): string => (string) $event->command);
        self::assertTrue($commands->contains(static fn (string $command): bool => str_contains($command, 'signals:process-inbox')));
        self::assertTrue($commands->contains(static fn (string $command): bool => str_contains($command, 'signals:process-projections')));

        $event = ['event_name' => 'custom.site.consent_probe', 'idempotency_key' => 'site-processing-1', 'consent_revision' => $grant->revision()];
        $this->withCookie($name, $value)
            ->withCredentials()
            ->postJson(route('signals.collect.browser-batch'), ['write_key' => $property->write_key, 'events' => [$event]])
            ->assertAccepted()
            ->assertJsonPath('receipts.0.status', 'pending');

        $receipt = SignalInbox::query()->sole();
        self::assertSame('pending', $receipt->status);

        $this->artisan('signals:process-inbox')->assertSuccessful();

        $receipt->refresh();
        self::assertSame('processed', $receipt->status);
        self::assertNotNull($receipt->event_id);
        self::assertGreaterThan(0, SignalProjectionWork::query()->count());

        $this->artisan('signals:process-projections')->assertSuccessful();

        self::assertSame(0, SignalProjectionWork::query()->count());
    }

    /**
     * @return array{0: TrackedProperty, 1: string, 2: string, 3: SignalConsent}
     */
    private function grantAnalyticsConsent(): array
    {
        $preferences = route('signals.consent.show');
        $response = $this->post($preferences, ['decision' => 'allow'])->assertRedirect($preferences);
        $property = TrackedProperty::query()->where('slug', 'saiffilfariz-website')->sole();
        $name = BrowserConsentCookie::nameFor($property->id);
        $cookie = $response->getCookie($name);
        self::assertNotNull($cookie);

        return [$property, $name, $cookie->getValue(), SignalConsent::query()->sole()];
    }

    public function test_explicit_commerce_source_references_resolve_to_installed_packages(): void
    {
        $references = [];
        $loaders = ClassLoader::getRegisteredLoaders();

        foreach (['app', 'bootstrap', 'config', 'database', 'routes', 'resources/views', 'tests'] as $directory) {
            $root = base_path($directory);

            if (! is_dir($root)) {
                continue;
            }

            $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));

            foreach ($files as $file) {
                $path = $file->getPathname();

                if (! $file->isFile() || $file->getExtension() !== 'php' || str_starts_with($path, base_path('bootstrap/cache').DIRECTORY_SEPARATOR)) {
                    continue;
                }

                $tokens = token_get_all((string) file_get_contents($path));
                $tokens = array_values(array_filter($tokens, static fn ($token): bool => ! is_array($token) || ! in_array($token[0], [T_WHITESPACE, T_COMMENT, T_DOC_COMMENT], true)));

                foreach ($tokens as $index => $token) {
                    if (! is_array($token) || ! in_array($token[0], [T_NAME_QUALIFIED, T_NAME_FULLY_QUALIFIED], true)) {
                        continue;
                    }

                    $name = ltrim($token[1], '\\');

                    if (! str_starts_with($name, 'AIArmada\\')) {
                        continue;
                    }

                    $previous = $tokens[$index - 1] ?? null;
                    $next = $tokens[$index + 1] ?? null;
                    $isImport = is_array($previous) && $previous[0] === T_USE && ($next === ';' || (is_array($next) && $next[0] === T_AS));
                    $isStaticReference = is_array($next) && $next[0] === T_DOUBLE_COLON;

                    if ($isImport || $isStaticReference) {
                        $references[$name] = substr($path, strlen(base_path()) + 1).':'.$token[2];
                    }
                }
            }
        }

        $missing = [];

        foreach ($references as $name => $location) {
            $found = false;

            foreach ($loaders as $loader) {
                if ($loader->findFile($name) !== false) {
                    $found = true;
                    break;
                }
            }

            if (! $found) {
                $missing[] = $name.' at '.$location;
            }
        }

        self::assertNotEmpty($references);
        self::assertSame([], $missing);
    }
}
