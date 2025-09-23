<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PrequalificationApplication;
use Illuminate\Support\Facades\Storage;

class PrequalificationController extends Controller
{
    /**
     * Show the application form for suppliers.
     */
    public function showPrequalificationForm()
    {
        return view('prequalification.form');
    }

    /**
     * Store a new prequalification application.
     */
    public function submitApplication(Request $request)
    {
        $validatedData = $request->validate([
            'companyName' => 'required|string|max:255',
            'contactPerson' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'category' => 'required|string|max:255',
            'document' => 'required|file|mimes:pdf,doc,docx|max:2048', // 2MB max
        ]);

        $path = $request->file('document')->store('documents', 'public');

        PrequalificationApplication::create([
            'companyName' => $validatedData['companyName'],
            'contactPerson' => $validatedData['contactPerson'],
            'email' => $validatedData['email'],
            'category' => $validatedData['category'],
            'document_path' => $path,
            'status' => 'pending'
        ]);

        return redirect()->route('prequalification.success');
    }

    /**
     * Show the success page after application submission.
     */
    public function showSuccessPage()
    {
        return view('prequalification.success');
    }

    /**
     * Show the admin dashboard with application counts.
     */
    public function showAdminDashboard()
    {
        // Fetch all applications and categorize them by status
        $applications = PrequalificationApplication::all();
        $pendingCount = $applications->where('status', 'pending')->count();
        $approvedCount = $applications->where('status', 'approved')->count();
        $rejectedCount = $applications->where('status', 'rejected')->count();

        return view('prequalification.admin-dashboard', compact('applications', 'pendingCount', 'approvedCount', 'rejectedCount'));
    }

    /**
     * Show the detailed view for a single supplier application.
     */
    public function reviewApplication($id)
    {
        // Find the application by its ID
        $application = PrequalificationApplication::findOrFail($id);

        // Define a checklist of compliance requirements
        $complianceChecklist = [
            'Business Registration Certificate',
            'Valid Tax Compliance Certificate',
            'Proof of VAT/PIN registration',
            'Audited Financial Statements (last 3 years)',
            'Letter of reference from at least three clients',
            'Compliance with national labor and environmental laws'
        ];

        // Return the view, passing the application data and checklist
        return view('prequalification.supplier-details', compact('application', 'complianceChecklist'));
    }

    /**
     * Update a supplier's status (approved/rejected) and redirect to dashboard.
     */
    public function updateStatus(Request $request, $id)
    {
        // Validate the incoming request for the status field
        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);
        
        // Find the application or fail
        $application = PrequalificationApplication::findOrFail($id);
        
        // Update the status based on the form input
        $application->status = $request->input('status');
        $application->save();

        // Redirect back to the admin dashboard with a success message
        return redirect()->route('admin.dashboard')->with('success', 'Application status updated successfully!');
    }

    /**
     * Download the supporting document for a supplier application.
     */
    public function downloadDocument($id)
    {
        $application = PrequalificationApplication::findOrFail($id);

        if ($application->document_path) {
            if (Storage::disk('public')->exists($application->document_path)) {
                return Storage::disk('public')->download($application->document_path);
            }
        }

        return redirect()->back()->with('error', 'Document not found.');
    }

    /**
     * Handle the supplier's request to view their application by email.
     */
    public function viewApplicationsByEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
        ]);

        $applications = PrequalificationApplication::where('email', $request->input('email'))->get();

        return view('prequalification.supplier-applications', compact('applications'));
    }

    /**
     * Show the form for a supplier to check their application status.
     */
    public function showTrackApplicationForm()
    {
        return view('prequalification.track-application');
    }
}
