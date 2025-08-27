<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    //show contact message
    public function index()
    {
        $contacts = Contact::all();
        return response()->json($contacts);
    }
    
    public function store(Request $request)
    {
        // ✅ Validate input
        $data = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:150',
            'message' => 'required|string',
        ]);

        // ✅ Save to database
        $contact = Contact::create($data);

        // (Optional) Send email notification
        // Mail::to('admin@example.com')->send(new ContactMail($contact));

        return response()->json([
            'success' => true,
            'message' => 'Your message has been received!',
            'data'    => $contact
        ], 201);
    }
}
