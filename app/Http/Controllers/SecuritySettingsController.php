<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SecuritySettingsController extends Controller
{
    public function update(Request $request)
{
    $request->validate([
        'google_analytics_property_id' => 'required|string', // Update validation rule
    ]);

    // Save the Google Analytics Property ID to the database
    $user = auth()->user();
    $user->google_analytics_property_id = $request->google_analytics_property_id; // Update to Property ID
    $user->save();

    return redirect()->route('settings.security')->with('success', 'Settings updated successfully.');
}

public function index()
{
    // Retrieve the current user's settings
    $user = auth()->user();
    $googleAnalyticsPropertyId = $user->google_analytics_property_id ?? ''; // Update to Property ID

    return view('settings.security', compact('googleAnalyticsPropertyId')); // Pass Property ID to the view
}

    public function show()
    {
        // This method can be used to show the settings page
        return view('settings.security');
    }
}