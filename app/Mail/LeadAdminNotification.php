<?php

namespace App\Mail;

use App\Models\LeadCapture;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LeadAdminNotification extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    // public int $tries = 3;
    // public int $backoff = 60;

    public function __construct(public LeadCapture $lead) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Lead Enquiry - ' . $this->lead->course . ' | ' . $this->lead->name,
            replyTo: [$this->lead->email],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'pages.emails.admin_notification', // change path if needed
            with: [
                'lead' => $this->lead
            ],
        );
    }
}
