<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Services\GoogleAnalyticsService; // If you're still using this
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    protected $analyticsService;

    public function __construct(GoogleAnalyticsService $analyticsService)
    {
        $this->analyticsService = $analyticsService;
    }

    public function index(): Response
    {
        // Retrieve the current authenticated user
        $user = auth()->user();
    
        // Get the Google Analytics Property ID from the user's settings
        $propertyId = $user->google_analytics_property_id;
    
        // Initialize visitor data
        $visitorData = [
            'total' => 0,
            'unique' => 0,
            'returning' => 0,
            'daily' => [],
        ];
    
        // Check if the property ID is set
        if (!$propertyId) {
            session()->flash('error', 'Please set your Google Analytics Property ID in the settings.');
        } else {
            try {
                // Fetch visitor data using the Google Analytics service
                $visitorData = $this->analyticsService->getVisitors();
            } catch (\Exception $e) {
                session()->flash('error', 'Error fetching visitor data: ' . $e->getMessage());
            }
        }
    
        // Retrieve articles and their visitor counts
        $articles = Article::all()->map(function ($article) {
            return [
                'title' => $article->title,
                'content' => $article->content,
                'visit_count' => $article->visitors()->count(),
            ];
        });
    
        return Inertia::render('Admin/Dashboard', [
            'visitorData' => $visitorData,
            'articles' => $articles,
            'seo' => [
                'title' => 'Admin Dashboard',
            ],
        ]);
    }
}