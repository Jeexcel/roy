<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Page;

class PagesTableSeeder extends Seeder
{
    public function run()
    {
        Page::create([
            'title' => 'Services',
            'content' => '<p>Your initial content for the Services page goes here.</p>',
        ]);

        Page::create([
            'title' => 'Company',
            'content' => '<p>Your initial content for the Company page goes here.</p>',
        ]);
    }
}