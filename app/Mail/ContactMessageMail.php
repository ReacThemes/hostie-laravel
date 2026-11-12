<?php

namespace App\Mail;

use App\Models\ContactMessage;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ContactMessageMail extends Mailable
{
    public function __construct(public ContactMessage $contact, public string $subjectPrefix = '')
    {
    }

    public function envelope(): Envelope
    {
        $clean = fn (string $v) => trim(preg_replace('/[\r\n\t]+/', ' ', $v));

        return new Envelope(
            subject: trim($clean($this->subjectPrefix) . ' New message from ' . $clean($this->contact->name)),
            replyTo: [new Address($this->contact->email, $clean($this->contact->name))],
        );
    }

    public function content(): Content
    {
        return new Content(text: 'mail.contact');
    }
}
