<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inquiry;
use App\Mail\InquirySubmittedMail;
use Illuminate\Support\Facades\Mail;

class InquiryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name'            => 'required|string|max:255',
            'email'           => 'required|email|max:255',
            'mobile'          => 'required|string|max:20',
            'product_name'    => 'required|string|max:255',
            'category_name'   => 'nullable|string|max:255',
            'collection_name' => 'nullable|string|max:255',
        ]);

        Inquiry::create([
            'name'            => $request->name,
            'email'           => $request->email,
            'mobile'          => $request->mobile,
            'product_name'    => $request->product_name,
            'category_name'   => $request->category_name,
            'collection_name' => $request->collection_name,
        ]);

        // Mail::to($request->email)->send(new InquirySubmittedMail($inquiry));
        return response()->json(['message' => 'Inquiry submitted successfully.']);
    }
}
