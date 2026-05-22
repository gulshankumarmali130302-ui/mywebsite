<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;

use App\Mail\ContactMail;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        return view('frontend.contact');
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'phone' => 'required',
        'message' => 'required',
    ]);

    Contact::create($validated);

    Mail::to('Kumawat.pramodkumar6@gmail.com')
        ->send(new ContactMail($validated));

    return response()->json([
        'status' => true,
        'message' => 'Message sent successfully!'
    ]);
}

}