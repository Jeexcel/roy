<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Main site preferences table
        Schema::create('site_preferences', function (Blueprint $table) {
            $table->id();
            $table->string('site_title');
            $table->string('site_logo')->nullable();
            $table->string('favicon')->nullable();
            $table->string('ceo_picture')->nullable();
            $table->timestamps();
        });

        // Team members table
        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('title');
            $table->string('picture');
            $table->unsignedTinyInteger('order')->default(0);
            $table->timestamps();
        });

        // Gallery table
        Schema::create('gallery_images', function (Blueprint $table) {
            $table->id();
            $table->string('image_path');
            $table->string('caption')->nullable();
            $table->unsignedInteger('order')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('gallery_images');
        Schema::dropIfExists('team_members');
        Schema::dropIfExists('site_preferences');
    }
};
