<?php

namespace App\Http\Controllers;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function create()
    {
        return view('contact.create');
    }

    public function store(Request $request)
    {
            
        $validated = $request->validate
        ([
            'name' => 'bail|required|max:100',
            'email' => 'bail|required|max:50',
            'comment' => 'bail|required|max:255',
        ]);
        Contact::create($validated);
        return redirect()->route('contact.index')->with('status', 'Contact Form Sent!');
    }
    public function index()
    {
        $contacts = Contact::all();
        return view('contact.index', ['contacts' => $contacts]);
    }
}
