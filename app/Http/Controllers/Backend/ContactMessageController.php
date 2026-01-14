<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    /**
     * Show contact form
     */

    public function index()
    {
        $messages = ContactMessage::get();

        return view('backend.pages.contactus.index', compact('messages'));
    }
    public function create()
    {
        return view('frontend.pages.contact');
    }

    /**
     * Save contact message
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:5'],
        ]);

        ContactMessage::create($validated);

        return back()->with('success', 'Thanks! Your message has been sent.');
    }

    // You can keep the rest empty or remove methods if you want.
}
