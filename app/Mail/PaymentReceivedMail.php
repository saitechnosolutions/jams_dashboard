<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentReceivedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $payment;
    public $application;

    public function __construct($payment, $application)
    {
        $this->payment = $payment;
        $this->application = $application;
    }

    public function build()
    {
        return $this->subject('Payment Confirmation')
                    ->view('pages.emails.payment_received');
    }
}
