<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGuestNotificationsTable extends Migration
{
    public function up()
    {
        Schema::create('guest_notifications', function (Blueprint $table) {
            $table->id();
            $table->string('email'); // Store guest email
            $table->string('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('guest_notifications');
    }
}