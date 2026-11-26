<?php

namespace App\Mail;

use App\Models\Enquiry;
use App\Models\Page;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * A reply to an enquirer, written and sent from the admin. Their answer comes back to the office email
 * (Site-wide settings → Contact details), and their original enquiry is quoted underneath.
 */
class EnquiryReplyMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Enquiry $enquiry,
        public string $replySubject,
        public string $body,
    ) {}

    public function envelope(): Envelope
    {
        $contact = Page::site()->section('contact');

        return new Envelope(
            subject: $this->replySubject,
            replyTo: filled($contact['email'] ?? null) ? [new Address($contact['email'], $contact['company'] ?? null)] : [],
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.enquiries.reply',
        );
    }
}
