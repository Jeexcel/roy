<?php

namespace App\Http\Controllers;

use App\Models\Page; // Import the Page model
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function services(): Response
    {
        // Fetch the page with the title "Services"
        $page = Page::where('title', 'Services')->first();

        // Handle the case where the page is not found
        if (!$page) {
            return abort(404); // You can also return a custom view or message
        }

        return Inertia::render('Public/ContentPage', [
            'kind' => 'services',
            'page' => [
                'title' => $page->title,
                'content' => $page->content,
            ],
            'seo' => [
                'title' => 'Services',
                'description' => 'Explore savings, credit, digital banking, and community financial services.',
            ],
        ]);
    }

    public function company(): Response
    {
        // Fetch the page with the title "Company"
        $page = Page::where('title', 'Company')->first();

        // Handle the case where the page is not found
        if (!$page) {
            return abort(404); // You can also return a custom view or message
        }

        return Inertia::render('Public/ContentPage', [
            'kind' => 'company',
            'page' => [
                'title' => $page->title,
                'content' => $page->content,
            ],
            'seo' => [
                'title' => 'Company',
                'description' => 'Learn about Daud Susu and the organization behind its community banking services.',
            ],
        ]);
    }
}