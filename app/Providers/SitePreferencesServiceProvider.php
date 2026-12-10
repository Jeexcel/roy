<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\SitePreference;
use App\Models\TeamMember;
use Illuminate\Support\Facades\Schema;

class SitePreferencesServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot()
    {
        $preferences = null;
        $teamMembers = collect();

        if (Schema::hasTable('site_preferences') && Schema::hasTable('team_members')) {
            $preferences = SitePreference::find(1);
            $teamMembers = TeamMember::orderBy('order')->take(4)->get();
        }

        view()->share('preferences', $preferences);
        view()->share('teamMembers', $teamMembers);
    }
}