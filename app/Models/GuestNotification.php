<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GuestNotification extends Model
{
    use HasFactory;

    // Specify the table if it's not the plural form of the model name
    protected $table = 'guest_notifications';

    // Define the fillable properties
    protected $fillable = [
        'email',
        'message',
        'is_read',
    ];


}