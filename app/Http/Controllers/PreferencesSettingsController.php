<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\SitePreference;
use App\Models\TeamMember;
use App\Models\GalleryImage;
use Illuminate\Support\Facades\DB;
use Spatie\Image\Image; // Make sure to import the Image class
use App\Models\Page; // Import the Page model
use App\Models\GuestNotification; // Import the GuestNotification model

class PreferencesSettingsController extends Controller
{

    public function __construct()

    {
        // Fetch the site preferences from the database
        $preferences = SitePreference::find(1);

        // Share the preferences with all views
        view()->share('preferences', $preferences);

    }
    // Show preferences dashboard

    // Add this method to retrieve the pages
    public function index()
    {
        // Fetch the site preferences from the database
        $preferences = SitePreference::find(1);
    
        // Fetch the pages
        $servicesPage = Page::where('title', 'Services')->first();
        $companyPage = Page::where('title', 'Company')->first();
    
        return view('settings.preferences', [
            'preferences' => $preferences,
            'teamMembers' => TeamMember::ordered()->get(),
            'galleryImages' => GalleryImage::ordered()->get(),
            'servicesPage' => $servicesPage,
            'companyPage' => $companyPage,
        ]);
    }
    
    // Add this method to update the page content
    public function updatePageContent(Request $request, $title)
    {
        $validated = $request->validate([
            'content' => 'required|string',
        ]);
    
        $page = Page::where('title', $title)->firstOrFail();
        $page->content = $validated['content'];
        $page->save();
    
        return back()->with('success', ucfirst($title) . ' page updated successfully!');
    }
    // Update site preferences


    public function updatePreferences(Request $request)
    {
        $validated = $request->validate([
            'site_title' => 'required|string|max:255',
            'site_logo' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'favicon' => 'nullable|image|mimes:png,ico|max:1024',
            'ceo_picture' => 'nullable|image|mimes:png,jpg,jpeg|max:2048'
        ]);
    
        DB::transaction(function () use ($request, $validated) {
            $prefs = SitePreference::firstOrCreate(['id' => 1]);
            $prefs->site_title = $validated['site_title'];
    
            // Handle the site logo separately
            if ($request->hasFile('site_logo')) {
                // Delete the old logo if it exists
                if ($prefs->site_logo) {
                    $oldFilePath = public_path($prefs->site_logo);
                    if (file_exists($oldFilePath)) {
                        unlink($oldFilePath); // Delete the old file
                    }
                }
    
                // Store the new logo in public/assets/images
                $file = $request->file('site_logo');
                $fileName = time() . '_' . $file->getClientOriginalName(); // Create a unique file name
    
                // Resize the image to 60x60 pixels using Spatie Image
                Image::load($file)
                    ->width(60)
                    ->height(60)
                    ->save(public_path('assets/images/' . $fileName)); // Save the resized image
    
                $prefs->site_logo = 'assets/images/' . $fileName; // Store the relative path in the database
            }
    
            // Handle favicon and CEO picture without resizing
            foreach (['favicon', 'ceo_picture'] as $field) {
                if ($request->hasFile($field)) {
                    // Delete the old file if it exists
                    if ($prefs->$field) {
                        $oldFilePath = public_path($prefs->$field);
                        if (file_exists($oldFilePath)) {
                            unlink($oldFilePath); // Delete the old file
                        }
                    }
    
                    // Store the new file in public/assets/images
                    $file = $request->file($field);
                    $fileName = time() . '_' . $file->getClientOriginalName(); // Create a unique file name
                    $file->move(public_path('assets/images'), $fileName); // Move the file to the desired location
    
                    $prefs->$field = 'assets/images/' . $fileName; // Store the relative path in the database
                }
            }
    
            $prefs->save(); // Save the preferences
        });
    
        return back()->with('success', 'Site preferences updated successfully!');
    }

    // Team Member Management
    public function storeTeamMember(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'picture' => 'required|image|mimes:png,jpg,jpeg|max:2048'
        ]);
    
        // Store the picture in public/assets/images
        $file = $request->file('picture');
        $fileName = time() . '_' . $file->getClientOriginalName(); // Create a unique file name
        $file->move(public_path('assets/images'), $fileName); // Move the file to the desired location
    
        TeamMember::create([
            'name' => $validated['name'],
            'title' => $validated['title'],
            'picture' => 'assets/images/' . $fileName, // Store the relative path in the database
            'order' => TeamMember::max('order') + 1
        ]);
    
        return back()->with('success', 'Team member added successfully!');
    }

    public function updateTeamMemberOrder(Request $request)
    {
        foreach ($request->order as $order => $id) {
            TeamMember::where('id', $id)->update(['order' => $order]);
        }

        return response()->json(['success' => true]);
    }

    public function destroyTeamMember($id)
    {
        $teamMember = TeamMember::findOrFail($id);
        $teamMember->delete();

        return response()->json(['success' => true]);
    }


    public function destroyGalleryImage($id)
    {
        $galleryImage = GalleryImage::findOrFail($id);
        $galleryImage->delete();

        return response()->json(['success' => true]);
    }

    // Gallery Management
    public function storeGalleryImage(Request $request)
    {
        $validated = $request->validate([
            'images.*' => 'required|image|mimes:png,jpg,jpeg|max:2048',
            'captions.*' => 'nullable|string|max:255'
        ]);
    
        DB::transaction(function () use ($request) {
            foreach ($request->file('images') as $index => $image) {
                // Store the image in public/assets/images
                $fileName = time() . '_' . $image->getClientOriginalName(); // Create a unique file name
                $image->move(public_path('assets/images'), $fileName); // Move the file to the desired location
                
                GalleryImage::create([
                    'image_path' => 'assets/images/' . $fileName, // Store the relative path in the database
                    'caption' => $request->captions[$index] ?? null,
                    'order' => GalleryImage::max('order') + 1
                ]);
            }
        });
    
        return back()->with('success', 'Images added to gallery successfully!');
    }

    public function updateGalleryImageOrder(Request $request)
    {
        foreach ($request->order as $order => $id) {
            GalleryImage::where('id', $id)->update(['order' => $order]);
        }

        return response()->json(['success' => true]);
    }

    public function showGuestNotifications()
{
     // Get the guest email from the request
    $notifications = GuestNotification::orderBy('created_at', 'desc')->get();
    return view('guest_notifications', compact('notifications'));
}

public function markAsRead($id)
{
    $notification = GuestNotification::findOrFail($id);
    $notification->is_read = true;
    $notification->save();

    return redirect()->back()->with('success', 'Notification marked as read.');
}

public function viewNotification($id)

{
    $notification = GuestNotification::findOrFail($id);

    // Mark the notification as read
    $notification->is_read = true;
    $notification->save();

    return view('notification_detail', compact('notification'));
}

   
}
