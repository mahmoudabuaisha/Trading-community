<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_are_indexable_with_structured_data(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('index, follow', false)
            ->assertSee('application/ld+json', false)
            ->assertSee('"name":"SN Tasks"', false)
            ->assertSee('https://www.instagram.com/sntradex', false)
            ->assertSee('<link rel="canonical" href="'.url('/').'">', false);
        $this->get('/privacy')->assertSee('<link rel="canonical" href="'.url('/privacy').'">', false);
    }

    public function test_the_members_space_stays_out_of_search(): void
    {
        $this->actingAs(User::factory()->create())->get('/app/overview')->assertSee('noindex, nofollow', false)->assertDontSee('application/ld+json', false);
    }

    public function test_robots_sitemap_and_search_console_tag(): void
    {
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /app', false)->assertSee('Sitemap: '.url('/sitemap.xml'), false);
        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml')->assertSee('<loc>'.url('/privacy').'</loc>', false);
        $this->get('/')->assertDontSee('google-site-verification', false);
        config(['services.google.site_verification' => 'abc123']);
        $this->get('/')->assertSee('<meta name="google-site-verification" content="abc123">', false);
    }
}
