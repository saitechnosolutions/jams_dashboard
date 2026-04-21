<?php

// app/Mail/LeadUserConfirmation.php

namespace App\Mail;

use App\Models\LeadCapture;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LeadUserConfirmation extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries   = 3;
    public int $backoff = 60;

    public function __construct(public readonly LeadCapture $lead) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'We received your enquiry — ' . config('app.name'),
        );
    }

    public function content(): Content
    {
        return new Content(
            htmlView: 'pages.emails.user-confirmation',
            textView: 'pages.emails.user-confirmation-text',
            with: ['lead' => $this->lead],
        );
    }
}
