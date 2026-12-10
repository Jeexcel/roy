<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SecuritySettingsController;
use App\Http\Controllers\PreferencesSettingsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\PageController;
use Inertia\Inertia;
use App\Models\TeamMember;

Route::get('/__inertia-test', function () {
    return Inertia::render('IntegrationTest', [
        'message' => 'Inertia React integration is active',
    ]);
})->name('inertia-test');

Route::get('/__design-foundation/{mode}', function (string $mode) {
    abort_unless(in_array($mode, ['public', 'admin'], true), 404);

    return Inertia::render('DesignFoundation', [
        'mode' => $mode,
    ]);
})->name('design-foundation');



Route::get('/', [HomeController::class, 'index'])->name('home'); // Give the route a name


Route::post('/send-email', [ContactController::class, 'sendEmail'])->name('send_email');
Route::get('/test-email', [ContactController::class, 'testEmail']);


Route::get('/team', function () {
    $teamMembers = TeamMember::ordered()->get();

    return Inertia::render('Public/Team', [
        'teamMembers' => $teamMembers->map(fn (TeamMember $member) => [
            'id' => $member->id,
            'name' => $member->name,
            'title' => $member->title,
            'picture_url' => $member->picture ? asset($member->picture) : null,
        ]),
        'seo' => [
            'title' => 'Team',
            'description' => 'Meet the team serving individuals and organizations through Daud Susu.',
        ],
    ]);
})->name('team');

Route::get('/landing', function () {
    return Inertia::render('Public/Contact', [
        'seo' => [
            'title' => 'Contact',
            'description' => 'Contact Daud Susu for banking, account, and service inquiries.',
        ],
    ]);
})->name('landing');

Route::get('/privacy-policy', function () {
    return Inertia::render('Public/Policy', [
        'policy' => 'privacy',
        'seo' => [
            'title' => 'Privacy Policy',
            'description' => 'Read the Daud Susu privacy policy.',
        ],
    ]);
})->name('privacy-policy');

Route::get('/articles/blog/{slug}', [ArticleController::class, 'showblog'])->name('articles.showblog');

Route::get('/terms-and-conditions', function () {
    return Inertia::render('Public/Policy', [
        'policy' => 'terms',
        'seo' => [
            'title' => 'Terms and Conditions',
            'description' => 'Read the Daud Susu terms and conditions.',
        ],
    ]);
})->name('terms-and-conditions');

Route::get('/run-commands', function () {
    Artisan::call('optimize:clear');

    return response()->json([
        'config_cache' => Artisan::output(),
    
    ]);
});
Route::get('/blogs', [ArticleController::class, 'allBlogs'])->name('articles.allBlogs');


Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/company', [PageController::class, 'company'])->name('company');

Route::resource('articles', ArticleController::class)->except(['show'])->middleware(['auth', 'verified']);
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

    Route::get('/settings/security', [SecuritySettingsController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('settings.security');
// Route to display guest notifications
Route::get('/guest-notifications', [PreferencesSettingsController::class, 'showGuestNotifications'])->middleware(['auth', 'verified'])->name('guest.notifications');

Route::get('/notifications/{id}', [PreferencesSettingsController::class, 'viewNotification'])->middleware(['auth', 'verified'])->name('notifications.read');

// Route to mark a notification as read
Route::post('/notifications/{id}/read', [PreferencesSettingsController::class, 'markAsRead'])->middleware(['auth', 'verified'])->name('notifications.markAsRead');

Route::put('/pages/update/{title}', [PreferencesSettingsController::class, 'updatePageContent']) ->middleware(['auth', 'verified'])->name('pages.update');

Route::post('/settings/security', [SecuritySettingsController::class, 'update'])
    ->middleware(['auth', 'verified'])
    ->name('settings.security.update');

// Preferences Routes
Route::prefix('preferences')->middleware(['auth', 'verified'])->group(function() {
    // Main preferences page
    Route::get('/', [PreferencesSettingsController::class, 'index'])->name('preferences.index');
    
    // Site preferences
    Route::post('/update', [PreferencesSettingsController::class, 'updatePreferences'])->name('preferences.update');
    
    // Team members
    Route::post('/team', [PreferencesSettingsController::class, 'storeTeamMember'])->name('preferences.team.store');
    Route::put('/team/order', [PreferencesSettingsController::class, 'updateTeamMemberOrder'])->name('preferences.team.order');
    Route::delete('/team/{teamMember}', [PreferencesSettingsController::class, 'destroyTeamMember'])->name('preferences.team.destroy');
    
    // Gallery images
    Route::post('/gallery', [PreferencesSettingsController::class, 'storeGalleryImage'])->name('preferences.gallery.store');
    Route::put('/gallery/order', [PreferencesSettingsController::class, 'updateGalleryImageOrder'])->name('preferences.gallery.order');
    Route::delete('/gallery/{galleryImage}', [PreferencesSettingsController::class, 'destroyGalleryImage'])->name('preferences.gallery.destroy');
});




Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
