<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str; // Import Str for slug generation
use Inertia\Inertia;
use Inertia\Response;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::all();
        return view('articles.index', compact('articles'));
    }

    public function create()
    {
        \Log::info('Create method accessed');
        return view('articles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'main_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:20480',
        ]);
    
        // Handle the main picture upload
        $mainPicturePath = null;
        if ($request->hasFile('main_picture')) {
            try {
                // Store the new picture with a unique filename
                $file = $request->file('main_picture');
                $fileName = time() . '_' . $file->getClientOriginalName(); // Create a unique file name
                $file->move(public_path('images'), $fileName); // Move the file to the desired location
    
                // Set the main picture path to the new file path
                $mainPicturePath = 'images/' . $fileName; // Save the relative path
                \Log::info('New main picture stored at: ' . $mainPicturePath); // Log the storage location
            } catch (\Exception $e) {
                \Log::error('Error storing main picture: ' . $e->getMessage());
                return redirect()->back()->withErrors(['main_picture' => 'There was an error uploading the image.']);
            }
        }
    
        // Create the article with the generated slug
        $article = Article::create([
            'title' => $request->title,
            'content' => $request->content,
            'slug' => Str::slug($request->title), // Generate slug from title
            'main_picture' => $mainPicturePath, // Save the path of the main picture
            'user_id' => auth()->id(), // Assuming you want to associate the article with the authenticated user
        ]);
    
        return redirect()->route('articles.index')->with('success', 'Article created successfully.');
    }
    
    public function update(Request $request, Article $article)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'main_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:20480', // Validate main_picture
        ]);
    
        // Handle the main picture upload
        $mainPicturePath = $article->main_picture; // Keep the existing picture by default
        if ($request->hasFile('main_picture')) {
            // If a new picture is uploaded, delete the old one
            if ($mainPicturePath) {
                $oldFilePath = public_path($mainPicturePath);
                if (file_exists($oldFilePath)) {
                    unlink($oldFilePath); // Delete the old file
                } else {
                    \Log::warning('Old picture not found: ' . $oldFilePath);
                }
            }
            try {
                // Store the new picture with a unique filename
                $file = $request->file('main_picture');
                $fileName = time() . '_' . $file->getClientOriginalName(); // Create a unique file name
                $file->move(public_path('images'), $fileName); // Move the file to the desired location
    
                // Set the main picture path to the new file path
                $mainPicturePath = 'images/' . $fileName; // Save the relative path
                \Log::info('New main picture stored at: ' . $mainPicturePath); // Log the storage location
            } catch (\Exception $e) {
                \Log::error('Error storing new main picture: ' . $e->getMessage());
                return redirect()->back()->withErrors(['main_picture' => 'There was an error uploading the new image.']);
            }
        }
    
        // Update the article
        $article->update([
            'title' => $request->title,
            'content' => $request->content,
            'slug' => Str::slug($request->title), // Regenerate slug from title
            'main_picture' => $mainPicturePath, // Update the path of the main picture
        ]);
    
        return redirect()->route('articles.index')->with('success', 'Article updated successfully.');
    }

    public function allBlogs(): Response
{
    $articles = Article::latest()->get();
    return Inertia::render('Public/Blogs', [
        'articles' => $articles->map(fn (Article $article) => [
            'id' => $article->id,
            'title' => $article->title,
            'slug' => $article->slug,
            'content' => $article->content,
            'excerpt' => Str::limit(strip_tags($article->content), 180),
            'main_picture' => $article->main_picture,
            'main_picture_url' => $article->main_picture ? asset($article->main_picture) : null,
            'created_at' => $article->created_at?->toISOString(),
        ]),
        'seo' => [
            'title' => 'Articles',
            'description' => 'Read the latest articles and updates from Daud Susu.',
        ],
    ]);
}
    public function edit(Article $article)
    {
        return view('articles.edit', compact('article'));
    }



    public function destroy(Article $article)
    {
        $article->delete();
        return redirect()->route('articles.index')->with('success', 'Article deleted successfully.');
    }

    public function showblog(string $slug): Response
    {
        // Find the article by slug
    $article = Article::where('slug', $slug)->firstOrFail();
    $previousBlogs = Article::where('id', '!=', $article->id)->latest()->take(5)->get(); // Fetch previous blogs
    return Inertia::render('Public/ArticleDetail', [
        'article' => [
            'id' => $article->id,
            'title' => $article->title,
            'slug' => $article->slug,
            'content' => $article->content,
            'main_picture_url' => $article->main_picture ? asset($article->main_picture) : null,
            'created_at' => $article->created_at?->toISOString(),
        ],
        'previousBlogs' => $previousBlogs->map(fn (Article $previous) => [
            'id' => $previous->id,
            'title' => $previous->title,
            'slug' => $previous->slug,
            'main_picture_url' => $previous->main_picture ? asset($previous->main_picture) : null,
        ]),
        'seo' => [
            'title' => $article->title,
            'description' => Str::limit(strip_tags($article->content), 160),
        ],
    ]);

    }
}