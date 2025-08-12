<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = Contact::all();

        return view('backend.contact.index', compact('contacts'));
    }
    public function store(Request $request)
    {
        // Step 1: Validation
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        // Step 2: Save to database
        Contact::create($validated);

        // Step 3: Redirect or response
        return redirect()->back()->with('success', 'Message sent successfully!');
    }

        //==========================================delete================================
    public function destroy($id)
    {
        $contacts = Contact::findOrFail($id);
        $contacts->delete();
        return redirect()->back()->with('message', 'Contact deleted successfully.');
    }
}
