<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PrequalificationApplication;
use Illuminate\Support\Facades\Storage;

class PrequalificationController extends Controller
{
    /**
     * Show the application form.
     */
    public function showApplicationForm()
    {
        // No applications are fetched here anymore since the list is on a separate page.
        return view('prequalification.applications');
    }

    /**
     * Store a new prequalification application.
     */
    public function storeApplication(Request $request)
    {
        $request->validate([
            'companyName' => 'required|string|max:255',
            'contactPerson' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'category' => 'required|string|max:255',
            'document' => 'nullable|mimes:pdf|max:2048',
        ]);

        $documentPath = null;
        if ($request->hasFile('document')) {
            $documentPath = $request->file('document')->store('documents', 'public');
        }

        PrequalificationApplication::create([
            'companyName' => $request->companyName,
            'contactPerson' => $request->contactPerson,
            'email' => $request->email,
            'category' => $request->category,
            'document_path' => $documentPath,
            'status' => 'pending',
        ]);

        return redirect()->route('prequalification.show')->with('success', 'Application submitted successfully!');
    }

    /**
     * Show a list of all pending applications.
     */
    public function showPendingApplications()
    {
        $applications = PrequalificationApplication::where('status', 'pending')->get();
        return view('prequalification.pending', compact('applications'));
    }

    /**
     * Show a detailed view of a specific application.
     */
    public function showDetailedApplication(PrequalificationApplication $application)
    {
        return view('prequalification.show', compact('application'));
    }

    /**
     * Approve a prequalification application.
     */
    public function approveApplication(PrequalificationApplication $application)
    {
        $application->status = 'approved';
        $application->save();

        return redirect()->route('prequalification.show.detailed', $application->id)->with('success', 'Application approved successfully.');
    }

    /**
     * Reject a prequalification application.
     */
    public function rejectApplication(PrequalificationApplication $application)
    {
        $application->status = 'rejected';
        $application->save();

        return redirect()->route('prequalification.show.detailed', $application->id)->with('success', 'Application rejected.');
    }
}
