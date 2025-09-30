<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ApplicationReceived;
use App\Mail\ApplicationApproved;
use App\Mail\ApplicationDenied;
use App\Models\Application; // Ensure this is the correct path to your Application model

class ApplicationController extends Controller
{
    // --- Method 1: When a new application is submitted ---
    public function store(Request $request)
    {
        // 1. Validate the request data
        $validatedData = $request->validate([
            // ... your validation rules here
            'user_id' => 'required', // Assuming the user is linked
            'details' => 'required|string',
        ]);

        // 2. Save the application
        $application = Application::create($validatedData);

        // 3. Send the "Application Received" email (queued for background processing)
        // Ensure the User model is accessible via $application->user and has an 'email' field
        Mail::to($application->user->email)->queue(new ApplicationReceived($application));

        return redirect()->route('applications.index')->with('success', 'Application submitted and confirmation email sent!');
    }


    // --- Method 2: When an admin approves or denies an application ---
    public function updateStatus(Request $request, Application $application)
    {
        // 1. Validate the status update request
        $request->validate([
            'status' => 'required|in:approved,denied',
        ]);

        // 2. Update the application status
        $application->update(['status' => $request->status]);

        // 3. Send the appropriate email notification (queued)
        if ($application->status === 'approved') {
            Mail::to($application->user->email)->queue(new ApplicationApproved($application));
            $message = 'Application approved and applicant notified.';
        } elseif ($application->status === 'denied') {
            Mail::to($application->user->email)->queue(new ApplicationDenied($application));
            $message = 'Application denied and applicant notified.';
        } else {
             $message = 'Application status updated.';
        }

        return back()->with('success', $message);
    }
}