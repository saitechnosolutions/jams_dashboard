<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Queue\SerializesModels;
use App\Models\Application;

class ApplicationSubmittedAdmin extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Application $application) {}

    public function envelope(): Envelope
    {
        $adminEmail = config('jams.admin_email', 'admissions@jamsmarine.edu.in');

        return new Envelope(
            from:    new Address('noreply@jamsmarine.edu.in', 'JAMS Application Portal'),
            to:      [new Address($adminEmail, 'JAMS Admissions Office')],
            subject: '📋 New Application: ' . $this->application->reference_no
                     . ' – ' . ($this->application->contact->full_name ?? 'Unknown'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'pages.mails.admin_notification',
            with: [
                'application' => $this->application,
                'contact'     => $this->application->contact,
                'personal'    => $this->application->personal,
                'education'   => $this->application->education,
                'marks'       => $this->application->marks,
                'documents'   => $this->application->documents,
                'referenceNo' => $this->application->reference_no,
                'courses'     => $this->application->courses_list,
                'submittedAt' => $this->application->updated_at->format('d M Y, h:i A'),
                'adminUrl'    => route('admin.applications.show', $this->application->id),
            ],
        );
    }
}