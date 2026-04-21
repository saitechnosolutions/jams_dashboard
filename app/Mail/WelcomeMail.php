<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public User $user) {}

    /**
     * Get the message envelope (subject + from).
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Welcome to ' . config('app.name') . ' — Registration Successful!',
        );
    }

    /**
     * Get the message content (which blade view to render).
     */
    public function content(): Content
    {
        return new Content(
            view: 'pages.emails.signup_mail',
            with: [
                'user'    => $this->user,
                'appName' => config('app.name'),
                'appUrl'  => config('app.url'),
                'loginUrl'=> route('login'),
            ],
        );
    }

    /**
     * Attachments — none for signup mail.
     */
    public function attachments(): array
    {
        return [];
    }
}