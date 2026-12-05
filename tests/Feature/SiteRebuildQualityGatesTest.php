<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteRebuildQualityGatesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_uses_the_repository_profile_instead_of_generated_hero_art(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('profile-charcoalgrey-', false)
            ->assertDontSee('home-hero-connected-intelligence', false)
            ->assertDontSee('home-beach-', false)
            ->assertSee('data-chapter="home"', false);
    }

    public function test_story_uses_repository_portraits(): void
    {
        $this->get('/story')
            ->assertOk()
            ->assertSee('profile-navyblue-', false)
            ->assertDontSee('story-reflective-closing-', false)
            ->assertSee('data-chapter="story"', false);
    }

    public function test_article_cover_does_not_present_generated_personal_imagery_as_a_photograph(): void
    {
        $post = \App\Models\Post::create([
            'slug' => 'portrait-provenance',
            'title' => 'Portrait provenance',
            'dek' => 'An editorial cover is used instead of an unverified photograph.',
            'pillar' => 'character',
            'format' => 'Essay',
            'audience' => 'Individual',
            'reading_time' => 1,
            'image' => 'story-reflective-closing',
            'body' => 'A note.',
            'published_at' => now()->subDay(),
        ]);

        $this->get($post->url())
            ->assertOk()
            ->assertSee('class="post-cover"', false)
            ->assertDontSee('story-reflective-closing-', false);
    }

    public function test_editorial_journey_preserves_authentic_photos_and_generated_art_is_decorative(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('id="journey-curiosity"', false)
            ->assertSee('id="journey-building"', false)
            ->assertSee('id="journey-business"', false)
            ->assertSee('id="journey-sharing"', false)
            ->assertSee('id="journey-impact"', false)
            ->assertSee('editorial-continuous-thread-400.webp', false)
            ->assertSee('story-saiffil-whizkid-1989-v1-', false)
            ->assertSee('profile-charcoalgrey-', false);

        $this->get('/build')
            ->assertOk()
            ->assertSee('editorial-blueprint-study-400.webp', false);

        foreach (['editorial-continuous-thread', 'editorial-blueprint-study'] as $name) {
            $this->assertFileExists(public_path('assets/img/opt/'.$name.'-400.webp'));
        }
    }

    public function test_home_recognition_renders_with_letter_link(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('id="recognition"', false)
            ->assertSee('assets/docs/matrade-surat-penghargaan-2026-09-30.pdf', false)
            ->assertSee('All sessions', false);
    }

    public function test_listed_only_engagement_has_no_detail_page(): void
    {
        $this->get('/talks/jpa-pbs-2025-ai')->assertNotFound();
    }

    public function test_talk_detail_carries_the_longer_thread_trail(): void
    {
        $this->get('/talks/matrade-celik-ai-2026-08')
            ->assertOk()
            ->assertSee('part of a longer thread', false)
            ->assertSee('/story#learning', false);
    }

    public function test_series_wall_reports_poster_count_and_filters_by_year(): void
    {
        $this->get('/talks/series/talk-with-ceo')
            ->assertOk()
            ->assertSeeText('72 posters');

        $filtered = $this->get('/talks/series/talk-with-ceo?year=2023')->assertOk();
        $filtered->assertSee('2023', false);
    }

    public function test_every_pillar_offers_a_next_step(): void
    {
        foreach (['code', 'commerce', 'influence', 'education', 'character'] as $pillar) {
            $this->get("/pillars/{$pillar}")
                ->assertOk()
                ->assertSee('From ideas to making.', false);
        }
    }

    public function test_build_page_embeds_an_enquiry_form(): void
    {
        $this->get('/build')->assertOk()->assertSee('Start a project conversation', false);
    }

    public function test_pages_emit_canonical_and_titles(): void
    {
        $this->get('/story')->assertOk()->assertSee('<link rel="canonical"', false);
        $this->get('/talks/matrade-celik-ai-2026-08')
            ->assertOk()
            ->assertSee('Kursus Celik AI', false);
    }

    public function test_sitemap_lists_pages_talks_and_series(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee('<urlset', false)
            ->assertSee('/talks/matrade-celik-ai-2026-08', false)
            ->assertSee('/talks/series/talk-with-ceo', false)
            ->assertSee('/build', false);
    }

    public function test_ideas_feed_is_valid_rss(): void
    {
        $this->get('/ideas/feed.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/rss+xml')
            ->assertSee('<rss version="2.0">', false)
            ->assertSee('<channel>', false);
    }

    public function test_image_manifest_covers_every_referenced_asset(): void
    {
        $opt = json_decode(file_get_contents(base_path('public/assets/img/opt/manifest.json')), true);
        $data = json_decode(file_get_contents(base_path('assets/data/engagements.json')), true);

        $missing = [];

        foreach ($data['engagements'] as $entry) {
            if (($entry['status'] ?? 'published') !== 'published') {
                continue;
            }

            if (empty($entry['listed_only'])) {
                if (! isset($opt['talk-'.$entry['slug']])) {
                    $missing[] = 'cover talk-'.$entry['slug'];
                }

                if (! empty($entry['letter']) && ! isset($opt['talk-'.$entry['slug'].'-letter'])) {
                    $missing[] = 'letter talk-'.$entry['slug'].'-letter';
                }
            }

            if (! empty($entry['poster']) && ! isset($opt[$entry['poster']])) {
                $missing[] = 'poster '.$entry['poster'];
            }
        }

        $seriesManifest = json_decode(
            file_get_contents(base_path('public/assets/img/series/talk-with-ceo/manifest.json')), true
        );
        $series = json_decode(file_get_contents(base_path('assets/data/series.json')), true);

        foreach ($series['series'][0]['episodes'] as $episode) {
            if (! isset($seriesManifest[$episode['poster']])) {
                $missing[] = 'series poster '.$episode['poster'];
            }
        }

        $this->assertSame([], $missing, 'Manifest gaps: '.implode(', ', $missing));
    }
}
