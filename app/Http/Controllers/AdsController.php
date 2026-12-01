<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Services\AdminService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Google AdSense placements. The publisher id comes from ADSENSE_CLIENT in
 * .env; administrators switch ads on and paste the ad-unit id of each place.
 * Subscribers and staff never see ads.
 */
class AdsController extends Controller
{
    /** Where ads may appear; each takes one ad unit made in AdSense. */
    public const PLACES = ['home', 'sidebar', 'content', 'lists'];

    public static function settings(): array
    {
        $stored = json_decode((string) Setting::where('key', 'ads')->value('value'), true);
        $slots = is_array($stored['slots'] ?? null) ? $stored['slots'] : [];

        return [
            'enabled' => (bool) ($stored['enabled'] ?? false),
            'slots' => collect(self::PLACES)->mapWithKeys(fn (string $place): array => [$place => (string) ($slots[$place] ?? '')])->all(),
        ];
    }

    /** What this visitor should see: nothing unless ads are on, configured, and they are not a subscriber or staff. */
    public function index(Request $request): JsonResponse
    {
        $client = (string) config('services.adsense.client');
        $user = $request->user('sanctum');
        $settings = self::settings();
        $show = $client !== '' && $settings['enabled'] && ! $user?->hasActiveSubscription() && ! $user?->isStaff();

        return response()->json([
            'show' => $show,
            'client' => $show ? $client : null,
            'slots' => $show ? array_filter($settings['slots']) : (object) [],
        ]);
    }

    public function adminIndex(Request $request): JsonResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        return response()->json([...self::settings(), 'client' => config('services.adsense.client') ?: null]);
    }

    public function update(Request $request, AdminService $admin): JsonResponse
    {
        abort_unless($request->user()->isAdmin(), 403);
        $data = $request->validate([
            'enabled' => ['required', 'boolean'],
            'slots' => ['present', 'array'],
            // An ad unit id is the digits of data-ad-slot.
            'slots.*' => ['nullable', 'string', 'regex:/^\d{6,20}$/'],
        ]);
        $slots = collect(self::PLACES)->mapWithKeys(fn (string $place): array => [$place => (string) ($data['slots'][$place] ?? '')])->all();
        Setting::updateOrCreate(['key' => 'ads'], ['value' => json_encode(['enabled' => $data['enabled'], 'slots' => $slots])]);
        $admin->record($request->user(), 'ads_updated', $data['enabled'] ? 'on' : 'off');

        return response()->json([...self::settings(), 'client' => config('services.adsense.client') ?: null]);
    }
}
