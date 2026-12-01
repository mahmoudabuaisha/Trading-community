<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdSenseTest extends TestCase
{
    use RefreshDatabase;

    public function test_ads_stay_off_until_the_publisher_id_is_set(): void
    {
        $this->get('/ads.txt')->assertNotFound();
        $this->get('/')->assertOk()->assertDontSee('adsbygoogle.js', false);
    }

    public function test_visitors_and_members_get_the_ad_script_and_ads_txt(): void
    {
        config(['services.adsense.client' => 'ca-pub-1682938371697496']);
        // Off in the admin center: only the verification tag, no ad script.
        $this->get('/')->assertSee('google-adsense-account', false)->assertDontSee('adsbygoogle.js', false);
        Setting::updateOrCreate(['key' => 'ads'], ['value' => json_encode(['enabled' => true, 'slots' => []])]);
        $this->get('/ads.txt')->assertOk()->assertSee('google.com, pub-1682938371697496, DIRECT, f08c47fec0942fa0', false);
        $this->get('/')->assertSee('adsbygoogle.js?client=ca-pub-1682938371697496', false);
        $this->actingAs(User::factory()->create())->get('/app/overview')->assertSee('adsbygoogle.js', false);
    }

    public function test_subscribers_and_staff_browse_without_ads(): void
    {
        config(['services.adsense.client' => 'ca-pub-1682938371697496']);
        Setting::updateOrCreate(['key' => 'ads'], ['value' => json_encode(['enabled' => true, 'slots' => []])]);
        $subscriber = User::factory()->create();
        $subscriber->forceFill(['is_premium' => true, 'premium_until' => null])->save();
        $this->actingAs($subscriber)->get('/app/overview')->assertDontSee('adsbygoogle.js', false);
        $this->actingAs(User::factory()->create(['role' => 'admin']))->get('/app/overview')->assertDontSee('adsbygoogle.js', false);
    }

    public function test_placements_show_only_when_switched_on_and_never_to_subscribers(): void
    {
        config(['services.adsense.client' => 'ca-pub-1682938371697496']);
        $admin = User::factory()->create(['role' => 'admin']);
        $member = User::factory()->create();
        $this->getJson('/api/ads')->assertOk()->assertJsonPath('show', false);

        $this->actingAs($member)->putJson('/api/admin/ads', ['enabled' => true, 'slots' => []])->assertForbidden();
        $this->actingAs($admin)->putJson('/api/admin/ads', ['enabled' => true, 'slots' => ['home' => 'abc']])->assertUnprocessable();
        $this->putJson('/api/admin/ads', ['enabled' => true, 'slots' => ['home' => '1234567890', 'sidebar' => '']])->assertOk()->assertJsonPath('slots.home', '1234567890');

        $this->actingAs($member)->getJson('/api/ads')->assertJsonPath('show', true)->assertJsonPath('slots.home', '1234567890')->assertJsonMissingPath('slots.sidebar');
        $member->forceFill(['is_premium' => true, 'premium_until' => null])->save();
        $this->actingAs($member->fresh())->getJson('/api/ads')->assertJsonPath('show', false);
    }
}
