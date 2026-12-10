<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log; // Make sure to import the Log facade
use App\Models\GuestNotification; // Add this at the top of your file
use App\Models\Notification; // Add this at the top of your file


class ContactController extends Controller
{



public function sendEmail(Request $request)
{
    // Validate the incoming request data
    $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'subject' => 'required|string|max:255',
        'message' => 'required|string', 
    ]);

    // Prepare the email data
    $data = [
        'first_name' => htmlspecialchars($request->first_name),
        'last_name' => htmlspecialchars($request->last_name),
        'email' => htmlspecialchars($request->email),
        'subject' => htmlspecialchars($request->subject),
        'emailmessage' => htmlspecialchars($request->message),
    ];

    // Log the email data for debugging
    Log::info('Email data:', $data);

    try {
        // Send the email
        Mail::send('emails.contact', $data, function ($emailmessage) use ($data) {
            $emailmessage->to('jexzel50@gmail.com')
                         ->subject('New Message From Daud SUSU Website: ' . $data['subject'])
                         ->from($data['email']);
        });

        // Log success message
        Log::info('Email sent successfully to: ' . $data['email'] . ' with subject: ' . $data['subject']);

        // Create a notification for the guest user
        GuestNotification::create([
            'email' => $data['email'],
            'message' => 'You have sent a message: ' . $data['subject'],
        ]);

        // Redirect back with a success message
        return redirect()->back()->with('success', 'Message sent successfully!');
    } catch (\Exception $e) {
        // Log the error message
        Log::error('Email sending failed: ' . $e->getMessage());

        // Redirect back with an error message
        return redirect()->back()->with('error', 'There was an error sending your message. Please try again.');
    }
}

    public function testEmail()
    {
        $data = [
            'first_name' => 'Test',
            'last_name' => 'User ',
            'email' => 'test@example.com',
            'subject' => 'Test Email',
            'emailmessage' => 'This is a test email.', // This is a string
        ];
    
        try {
            Mail::send('emails.contact', $data, function($emailmessage) use ($data) {
                $emailmessage->to('jexzel50@gmail.com') // Change to your email
                        ->subject($data['subject']);
            });
            return 'Email sent successfully!';
        } catch (\Exception $e) {
            return 'Error: ' . $e->getMessage();
        }
    }
}