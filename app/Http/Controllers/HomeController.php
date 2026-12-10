<?php

namespace App\Http\Controllers;

use App\Models\GalleryImage; // Import the GalleryImage model
use App\Models\Article; // Import the Article model
use App\Models\TeamMember;
use App\Models\SitePreference;
use Inertia\Inertia;
use Inertia\Response;


class HomeController extends Controller
{
    public function index(): Response
{
    // Fetch all gallery images ordered by the 'order' column
    $galleryImages = GalleryImage::orderBy('order')->get();

    // Fetch the latest articles (you can adjust the query as needed)
    $articles = Article::latest()->take(3)->get(); // Fetch the latest 3 articles

    $teamMembers = TeamMember::ordered()->take(4)->get();
    $preferences = SitePreference::find(1);

    return Inertia::render('Public/Home', [
        'galleryImages' => $galleryImages->map(fn (GalleryImage $image) => [
            'id' => $image->id,
            'image_path' => $image->image_path,
            'image_url' => $image->image_path ? asset($image->image_path) : null,
            'caption' => $image->caption,
            'order' => $image->order,
        ]),
        'articles' => $articles->map(fn (Article $article) => [
            'id' => $article->id,
            'title' => $article->title,
            'slug' => $article->slug,
            'content' => $article->content,
            'main_picture' => $article->main_picture,
            'main_picture_url' => $article->main_picture ? asset($article->main_picture) : null,
            'created_at' => $article->created_at?->toISOString(),
        ]),
        'teamMembers' => $teamMembers->map(fn (TeamMember $member) => [
            'id' => $member->id,
            'name' => $member->name,
            'title' => $member->title,
            'picture' => $member->picture,
            'picture_url' => $member->picture ? asset($member->picture) : null,
        ]),
        'preferences' => $preferences ? [
            'site_title' => $preferences->site_title,
            'site_logo' => $preferences->site_logo ? asset($preferences->site_logo) : null,
            'favicon' => $preferences->favicon ? asset($preferences->favicon) : null,
            'ceo_picture' => $preferences->ceo_picture ? asset($preferences->ceo_picture) : null,
        ] : null,
        'seo' => [
            'title' => $preferences?->site_title ?: 'Daud Susu',
            'description' => 'Financial and community banking services designed for individuals, businesses, and organizations.',
        ],
    ]);
}
}