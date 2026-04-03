<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    // Show contact form
    public function index()
    {
        return view('contact.index'); // Your contact Blade file
    }

    // Handle form submission
    public function store(Request $request)
    {
        // Validate form inputs
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Save to database
        ContactMessage::create([
            'name'    => $request->name,
            'email'   => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        // Send email (example using log driver)
        Mail::raw(
            "Message from {$request->name} ({$request->email}):\n\n{$request->message}",
            function ($message) use ($request) {
                $message->to('info@example.com')
                        ->subject($request->subject);
            }
        );

        // Redirect back with success message
        return back()->with('success', 'Your message has been sent. Thank you!');
    }
}
