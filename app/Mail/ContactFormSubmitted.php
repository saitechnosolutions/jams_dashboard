<?php

namespace App\Mail;

use App\Models\ContactSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactFormSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public readonly ContactSubmission $submission
    ) {}

    /**
     * Get the message envelope (subject + sender).
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "New Contact Enquiry from {$this->submission->full_name}",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'pages.emails.contact-submission',
            with: [
                'submission' => $this->submission,
            ],
        );
    }
}