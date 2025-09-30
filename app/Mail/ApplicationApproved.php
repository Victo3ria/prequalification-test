<?php

namespace App\Mail;

use App\Models\PrequalificationApplication; // Use the correct model
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ApplicationApproved extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    // CRITICAL FIX: The Mailable needs a public property 
    // to pass the data to the view.
    public PrequalificationApplication $application;

    /**
     * Create a new message instance.
     */
    public function __construct(PrequalificationApplication $application)
    {
        // CRITICAL FIX: Assign the passed object to the public property.
        // This makes it available in the build() method and the Blade template.
        $this->application = $application; 
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            // Use the contact person's name or a default value
            subject: 'Congratulations! Your Prequalification Application Has Been Approved',
        );
    }

    /**
     * Get the message content.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.applications.approved',
            // No need to pass 'application' here if you're using public properties
            // with Markdown mailables, but it's good practice for safety.
            with: [
                'application' => $this->application,
            ],
        );
    }
    
    // ... rest of the class
}