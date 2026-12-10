<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Masoudi\Laravel\Visitors\Contracts\Visitable;
use Masoudi\Laravel\Visitors\Traits\InteractsWithVisitors;
use Illuminate\Support\Str;

class Article extends Model implements Visitable
{
    use HasFactory, InteractsWithVisitors;

    // Define the fillable properties
    protected $fillable = [
        'title',
        'slug',
        'content',
        'main_picture', // New column for the main picture
        'user_id' // Assuming you want to keep track of the author
    ];

    // Define the relationship with the User model
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // You can add a method to handle the pictures in the content
    public function getPicturesFromContent()
    {
        // Assuming you are using a specific format to include pictures in the content
        // For example, you might use <img src="..."> tags in the content
        preg_match_all('/<img src="([^"]+)"/', $this->content, $matches);
        return $matches[1]; // Return an array of image URLs
    }

    // Optionally, you can add a method to generate a slug from the title
    public function generateSlug()
    {
        $this->slug = Str::slug($this->title);
    }

    // You can also add any additional methods or relationships here
}