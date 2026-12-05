<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApprovedEditorialDesignTest extends TestCase
{
    use RefreshDatabase;

    public function test_six_primary_destinations_keep_their_routes_and_design_identity(): void
    {
        $pages = [
            '/' => ['v3-page--home', 'Different worlds.'],
            '/story' => ['v3-page--story', 'It all began'],
            '/creations' => ['v3-page--work', 'From imagination'],
            '/speaking' => ['v3-page--speaking', 'Knowledge is meant'],
            '/ideas' => ['v3-page--ideas', 'Always a student.'],
            '/work' => ['v3-page--contact', 'Good things begin'],
        ];

        foreach ($pages as $path => [$pageClass, $headline]) {
            $this->get($path)
                ->assertOk()
                ->assertSee($pageClass, false)
                ->assertSee($headline, false)
                ->assertSee('aria-label="Primary navigation"', false)
                ->assertSee('aria-label="Site menu"', false);
        }
    }

    public function test_mobile_first_navigation_preserves_canonical_destinations(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('href="'.route('story').'"', false)
            ->assertSee('href="'.route('creations').'"', false)
            ->assertSee('href="'.route('speaking').'"', false)
            ->assertSee('href="'.route('ideas').'"', false)
            ->assertSee('href="'.route('work').'"', false)
            ->assertSee('data-burger', false);
    }

    public function test_home_uses_approved_visual_structure_without_unverified_testimonial(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('v3-journey__steps', false)
            ->assertSee('v3-pillars__grid', false)
            ->assertSee('discipline-code.svg', false)
            ->assertSee('discipline-character.svg', false)
            ->assertSee('journey-curiosity', false)
            ->assertSee('journey-purpose', false)
            ->assertSee('proof-airasia-cellmaxx-tarmac-', false)
            ->assertSee('images/identity/monogram.svg', false)
            ->assertSee('v3-home-portrait', false)
            ->assertSee('profile-charcoalgrey-', false)
            ->assertDontSee('home-editorial-portrait-', false)
            ->assertDontSee('home-beach-', false)
            ->assertDontSee('Aisyah Rahman')
            ->assertDontSee('Next programme')
            ->assertDontSee('Reserve a seat');
    }

    public function test_work_together_keeps_the_live_enquiry_form(): void
    {
        $this->get('/work')
            ->assertOk()
            ->assertSee('id="enquire"', false)
            ->assertSee('Ways we can collaborate', false)
            ->assertSee('Tell me about your idea.', false);
    }

    public function test_custom_identity_artwork_is_complete(): void
    {
        foreach (['code', 'commerce', 'influence', 'education', 'character'] as $topic) {
            $this->assertFileExists(public_path('images/identity/discipline-'.$topic.'.svg'));
            $this->assertFileExists(public_path('images/identity/topic-'.$topic.'.svg'));
            $this->get('/pillars/'.$topic)
                ->assertOk()
                ->assertSee('topic-'.$topic.'.svg', false);
        }

        foreach (['monogram', 'technical-grid', 'connections', 'archive-lines', 'stage-lines', 'hero-archive', 'hero-studio', 'hero-stage', 'hero-conversation', 'hero-systems', 'hero-strategy', 'hero-learning'] as $asset) {
            $this->assertFileExists(public_path('images/identity/'.$asset.'.svg'));
        }
    }

    public function test_approved_artwork_keys_exist_in_optimized_asset_manifest(): void
    {
        $manifest = json_decode(
            file_get_contents(base_path('public/assets/img/opt/manifest.json')),
            true,
            flags: JSON_THROW_ON_ERROR,
        );

        foreach ([
            'editorial-confluence-v1',
            'profile-bluevest',
            'story-saiffil-whizkid-1989-v1',
            'pillar-code',
            'profile-charcoalgrey',
        ] as $asset) {
            $this->assertArrayHasKey($asset, $manifest, "Missing approved design asset: {$asset}");
        }
    }
}
