<?php

namespace App\Mail;

use App\Models\PrequalificationApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ApplicationDenied extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;
    
    // 💡 FIX 1: Declare the application property as public
    public PrequalificationApplication $application;

    /**
     * Create a new message instance.
     */
    // 💡 FIX 2: Add the constructor to receive and save the application data
    public function __construct(PrequalificationApplication $application)
    {
        $this->application = $application;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Update Regarding Your Application Status', // Updated Subject
        );
    }

    /**
     * Get the message content.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.applications.denied', // Updated View
            with: [
                'application' => $this->application,
            ],
        );
    }
}