<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\usermodel;

class ContactFormController extends Controller
{
    //
    function addUserForm(){
        echo "hello Everyone !!";
    }
    public function get_in_touch(){
       return view('pages.thank-you');
    }

    // public function store(Request $request)
    // {
    // // Validate input
    // $request->validate([
    //     'firstname' => 'required|string|max:255',
    //     'lastName' => 'required|string|max:255',
    //     'email' => 'required|string|max:15|unique:users,email',
    //     'number' => 'required|string|max:15|unique:users,number',
    //     'message' => 'required|string|max:255',
    // ]);

    // Save data
    // $user = new usermodel();
    // $user->firstname = $request->firstname;
    // $user->lastName = $request->lastName;
    // $user->email = $request->email;
    // // $user->number = $request->number;
    // $user->message = $request->message;
    // $user->save();

    // return response()->json(['message' => 'User data saved successfully!', 'user' => $user], 201);
    // }

    public function create()
    {
        return view('/contact');  // Return your form view
    }

    public function store(Request $request)
    {
        // Validate the form data
        $validated = $request->validate([
        'firstname' => 'required|string|max:255',
        'lastName' => 'required|string|max:255',
        'email' => 'required|string|max:15|unique:users,email',
        'number' => 'required|string|max:15|unique:users,number',
        'message' => 'required|string|max:255',
            // Add other validation rules as necessary
        ]);

        // Insert the data into the database
        usermodel::create($validated);

        // Redirect or return a success message
        return redirect()->route('/contact')->with('success', 'Data submitted successfully!');
    }
}
