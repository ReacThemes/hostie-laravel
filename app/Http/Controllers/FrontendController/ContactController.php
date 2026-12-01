<?php

namespace App\Http\Controllers\FrontendController;

use App\Http\Controllers\Controller;
use App\Mail\ContactAutoReply;
use App\Mail\ContactMessageMail;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        // Honeypot: real visitors never fill this hidden field.
        if (filled($request->input('website'))) {
            return back()->with('contact_status', cms('global.contact_form.success_message'));
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50', 'regex:/^[0-9+()\-.\s]*$/'],
            'country' => ['nullable', 'string', 'max:100'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ], [
            'phone.regex' => 'Please enter a valid phone number.',
            'message.min' => 'Please write a little more so we can help you.',
        ]);

        $contact = ContactMessage::create($data + ['ip' => $request->ip()]);

        $settings = cms('global.contact_form');
        $recipient = $settings['recipient'] ?: config('mail.from.address');

        try {
            Mail::to($recipient)->send(new ContactMessageMail($contact, (string) $settings['subject_prefix']));
            $contact->update(['mail_sent' => true]);

            if (! empty($settings['auto_reply'])) {
                $body = str_replace('{name}', $contact->name, (string) $settings['auto_reply_text']);
                Mail::to($contact->email)->send(new ContactAutoReply($body));
            }
        } catch (Throwable $e) {
            // The message is already safely stored; just log the delivery problem.
            report($e);
        }

        return redirect($this->previousUrl(route('contact')).'#send-message')->with('contact_status', $settings['success_message']);
    }
}
