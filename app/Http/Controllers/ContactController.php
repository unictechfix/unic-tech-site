<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Mail\ContactMail;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'query' => 'required|string|max:5000',
        ]);

        // Note: Recipient email will be configured later by the user in .env
        // For now, using a placeholder or common address
        $recipient = config('mail.from.address', 'unictechfix@gmail.com');
        
        try {
            Mail::to($recipient)->send(new ContactMail($data));
            return back()->with('success', 'Your message has been sent successfully! We will get back to you soon.');
        } catch (\Exception $e) {
            return back()->with('error', 'Sorry, there was an issue sending your email. Please try again or contact us via WhatsApp.');
        }
    }
}
