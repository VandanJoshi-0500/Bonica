<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // Validate the form data
        $request->validate([
            'firstname' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string',
            'number' => 'required|string|unique:contacts,number',
        ]);

        // Save the data into the database
        Contact::create([
            'firstname' => $request->firstname,
            'lastname' => $request->lastName,
            'email' => $request->email,
            'message' => $request->message,
            'number' => $request->number ?? null,
        ]);

        return back()->with('success', 'Your message has been sent successfully!');
    }
}

