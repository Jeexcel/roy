<?php 

namespace App\Http\Controllers;

use App\Models\SitePreference;

class BaseController extends Controller
{
    public function __construct()
    {
        // Fetch the site preferences from the database
        $preferences = SitePreference::find(1);

        // Share the preferences with all views
        view()->share('preferences', $preferences);
    }
}