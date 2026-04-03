<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // Validation
        $validated = $request->validate([
            'name' => 'required|string|min:3',
            'email' => 'required|email',
            'phone' => 'required|digits:10',
            'message' => 'required|min:10|max:500',
        ]);

        // Save data
        Contact::create($validated);

        return response()->json([
            'message' => 'Contact saved successfully'
        ], 200);
    }
}