<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request\ContactRequest;
use Illuminate\Mail\ContactFormSubmitted;
use Illuminate\Support\Facades\Mail;
use App\Models\contact;
use Illuminate\Http\RedirectResponse;




class ContactController extends Controller
{
    public function create(){
  

    return view('create');

   }

    public function store(ContactRequest $request): RedirectResponse
    {
     $data = $request->validated();

        // Optionally save to DB
        if (class_exists(ContactMessage::class)) {
            ContactMessage::create($data);
        }
        $adminEmail = config('kumarianjali26486@gmail.com');
        Mail::to($adminEmail)->send(new ContactFormSubmitted($data));

        // If you want to send confirmation to user:
        // Mail::to($data['email'])->send(new ContactFormSubmitted($data, true));

        return redirect()->route('create')
                         ->with('success', 'Thanks! Your message has been sent.');
    }
}

