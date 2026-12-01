<?php

namespace App\Http\Controllers\FrontendController;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        // Honeypot: real visitors never fill this hidden field.
        if (filled($request->input('website'))) {
            return redirect($this->previousUrl(route('home')).'#newsletter')->with('newsletter_status', 'Thanks! You are subscribed.');
        }

        $data = $request->validateWithBag('newsletter', [
            'email' => ['required', 'email:rfc', 'max:255'],
        ], ['email.email' => 'Please enter a valid email address.']);

        Subscriber::firstOrCreate(['email' => strtolower($data['email'])], ['ip' => $request->ip()]);

        // Same answer whether or not the address was already subscribed.
        return redirect($this->previousUrl(route('home')).'#newsletter')->with('newsletter_status', 'Thanks! You are subscribed.');
    }
}
