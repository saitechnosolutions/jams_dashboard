<?php

namespace App\Mail;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ApplicationSubmittedApplicant extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Application $application) {}

    public function envelope(): Envelope
    {
        $name  = $application->contact->full_name ?? $application->personal->full_name ?? 'Applicant';
        $email  = $application->contact->email ?? $application->personal->candidate_email ?? 'Email';
        // $email = $application->contact->email ?? $application->personal->candidate_email;

        return new Envelope(
            from:    new Address('kesavaraj@saitechnosolutions.net', 'JAMS Admissions'),
            to:      [new Address($email, $name)],
            subject: 'Application Received – ' . $this->application->reference_no . ' | JAMS',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'pages.mails.applicant_confirmation',
            with: [
                'application' => $this->application,
                'name'        => $this->application->contact->full_name
                                 ?? $this->application->personal->full_name,
                'referenceNo' => $this->application->reference_no,
                'courses'     => $this->application->courses_list,
                'submittedAt' => $this->application->updated_at->format('d M Y, h:i A'),
            ],
        );
    }
}