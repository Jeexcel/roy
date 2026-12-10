<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function share(Request $request): array
    {
        $preferences = null;

        if (\Illuminate\Support\Facades\Schema::hasTable('site_preferences')) {
            $preferences = \App\Models\SitePreference::find(1);
        }

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user()?->only(['id', 'name', 'email', 'email_verified_at']),
            ],
            'preferences' => $preferences ? [
                'site_title' => $preferences->site_title,
                'site_logo' => $preferences->site_logo ? asset($preferences->site_logo) : null,
                'favicon' => $preferences->favicon ? asset($preferences->favicon) : null,
                'ceo_picture' => $preferences->ceo_picture ? asset($preferences->ceo_picture) : null,
            ] : null,
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
        ];
    }
}
