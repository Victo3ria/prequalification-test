<?php

namespace App\Mail;

use App\Models\PrequalificationApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ApplicationReceived extends Mailable implements ShouldQueue // Implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $application;

    public function __construct($application)
    {
        $this->application = $application;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Application Received Awaiting Approval',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.applications.received',
            with: [
                'application' => $this->application,
            ],
        );
    }
}