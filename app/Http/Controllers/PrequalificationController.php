<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PrequalificationApplication;
use App\Models\ApplicationDocument;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\ApplicationReceived;
use App\Mail\ApplicationApproved;
use App\Mail\ApplicationDenied;
use Illuminate\Support\Str;

class PrequalificationController extends Controller
{
    /**
     * Show the prerequisite checklist page before the application starts.
     */
    public function showPrerequisitePage()
    {
        $prerequisites = [
            'Business Registration Certificate',
            'Valid Tax Compliance Certificate',
            'Proof of VAT/PIN registration',
            'Audited Financial Statements (last 3 years)',
        ];

        return view('prequalification.prerequisites', compact('prerequisites'));
    }

    /**
     * Show the first step of the prequalification form (e.g., Personal Info).
     */
    public function showStep1Form()
    {
        $data = Session::get('prequalification_data', []);
        return view('prequalification.step1', compact('data'));
    }

    /**
     * Store the first step's data in the session and redirect to the next step.
     */
    public function storeStep1(Request $request)
    {
        $validatedData = $request->validate([
            'contactPerson' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phoneNumber' => 'required|string|max:255',
            'physicalAddress' => 'required|string|max:255',
        ]);
        
        // CHECK FOR DUPLICATE EMAIL BEFORE PROCEEDING
        if (PrequalificationApplication::where('email', $validatedData['email'])->exists()) {
            return redirect()->route('prequalification.step1')
                             ->with('error', 'An application with this email already exists. Please track your existing application instead or use a different email.');
        }

        Session::put('prequalification_data', $validatedData);
        return redirect()->route('prequalification.step2');
    }

    /**
     * Show the second step of the prequalification form (e.g., Company Info).
     */
    public function showStep2Form()
    {
        if (!Session::has('prequalification_data')) {
            return redirect()->route('prequalification.step1')->with('error', 'Please complete the first step first.');
        }
        $data = Session::get('prequalification_data', []);
        return view('prequalification.step2', compact('data'));
    }

    /**
     * Store the second step's data in the session and redirect to the next step.
     */
    public function storeStep2(Request $request)
    {
        $validatedData = $request->validate([
            'companyName' => 'required|string|max:255',
            'category' => 'required|string|max:255',
        ]);
        
        $mergedData = array_merge(Session::get('prequalification_data'), $validatedData);
        Session::put('prequalification_data', $mergedData);

        return redirect()->route('prequalification.step3');
    }
    
    /**
     * Show the third and final step of the prequalification form (Documents).
     */
    public function showStep3Form()
    {
        if (!Session::has('prequalification_data')) {
            return redirect()->route('prequalification.step1')->with('error', 'Please complete the previous steps first.');
        }
        return view('prequalification.step3');
    }

    /**
     * Handle the final submission, including multiple document uploads.
     */
    public function submitApplication(Request $request)
    {
        // Retrieve data from the session
        $data = Session::get('prequalification_data');

        if (!$data || !isset($data['contactPerson']) || !isset($data['email'])) {
            return redirect()->route('prequalification.step1')->with('error', 'Please complete the previous steps first.');
        }

        // Validation for files
        $validator = Validator::make($request->all(), [
            'documents.business_registration' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
            'documents.tax_compliance' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
            'documents.vat_pin' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
            'documents.financial_statements' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // 1. Create the main application record
        $application = PrequalificationApplication::create(array_merge($data, [
            'status' => 'Pending Review',
        ]));

        // 2. Handle multiple file uploads
        foreach ($request->file('documents') as $type => $file) {
            $path = $file->store('documents/' . $application->id, 'public');
            $fileName = $file->getClientOriginalName();

            // Save each document's details to the new table
            $application->documents()->create([
                'document_type' => ucwords(str_replace('_', ' ', $type)),
                'file_name' => $fileName,
                'path' => $path,
            ]);
        }
        
        // 3. SEND THE "APPLICATION RECEIVED" EMAIL (NEW LOGIC)
        // Ensure $application->email holds the correct recipient email address
        Mail::to($application->email)->queue(new ApplicationReceived($application));

        // 4. Clear the session data
        Session::forget('prequalification_data');

        return redirect()->route('prequalification.success')->with('success', 'Your application has been submitted successfully! A confirmation email has been sent.');
    }

    /**
     * Display the success page after application submission.
     */
    public function showSuccessPage()
    {
        return view('prequalification.success');
    }

    /**
     * Display the form to track an application.
     */
    public function showTrackApplicationForm()
    {
        return view('prequalification.track-application');
    }

    /**
     * View applications by email.
     */
    public function viewApplicationsByEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
        ]);

        $applications = PrequalificationApplication::where('email', $request->input('email'))->get();

        return view('prequalification.supplier-applications', compact('applications'));
    }

    // -----------------------------------------------------------
    // UPDATED METHOD: showAdminDashboard (Added status filter)
    // -----------------------------------------------------------
    /**
     * Show the admin dashboard, optionally filtering by status.
     */
    public function showAdminDashboard(Request $request)
    {
        // Get the status filter from the request (e.g., /dashboard?status=Approved)
        $statusFilter = $request->query('status');

        // Start the query builder
        $query = PrequalificationApplication::latest();
        
        // Apply filter if a valid status is provided
        // We use the exact status strings stored in the database
        if (in_array($statusFilter, ['Pending Review', 'Approved', 'Rejected'])) {
            $query->where('status', $statusFilter);
        }
        
        // Execute the query with pagination
        $applications = $query->paginate(10);
        
        // Always calculate the total counts for the cards
        $pendingCount = PrequalificationApplication::where('status', 'Pending Review')->count();
        $approvedCount = PrequalificationApplication::where('status', 'Approved')->count();
        $rejectedCount = PrequalificationApplication::where('status', 'Rejected')->count();

        // Pass the current filter to the view to highlight the active card
        $currentFilter = $statusFilter;

        return view('prequalification.admin-dashboard', 
            compact('applications', 'pendingCount', 'approvedCount', 'rejectedCount', 'currentFilter')
        );
    }

    /**
     * Show a single application for review.
     */
    public function reviewApplication($id)
    {
        // FIX: Eager load the 'documents' relationship to ensure all documents 
        // are available in the view for the dynamic checklist and download links.
        $application = PrequalificationApplication::with('documents')->findOrFail($id);

        $complianceChecklist = [
            'Business Registration Certificate',
            'Valid Tax Compliance Certificate',
            'Proof of VAT/PIN registration',
            'Audited Financial Statements', // Note: Using the key saved in submitApplication
        ];

        return view('prequalification.supplier-details', compact('application', 'complianceChecklist'));
    }

    /**
     * Update application status (Approval/Rejection).
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);
        
        $application = PrequalificationApplication::findOrFail($id);
        $oldStatus = $application->status;

        $newStatus = $request->input('status');
        
        // Update the status only if it's actually changing
        if ($oldStatus !== $newStatus) {
            $application->status = $newStatus;
            $application->save();

            // SEND THE APPROVAL/DENIAL EMAIL (NEW LOGIC)
            if ($newStatus === 'approved') {
                Mail::to($application->email)->queue(new ApplicationApproved($application));
                $message = 'Application approved and applicant notified via email.';
            } elseif ($newStatus === 'rejected') {
                Mail::to($application->email)->queue(new ApplicationDenied($application));
                $message = 'Application rejected and applicant notified via email.';
            }
        } else {
             $message = 'Application status was already set to ' . ucwords($newStatus) . '.';
        }

        return redirect()->route('admin.dashboard')->with('success', $message);
    }

    /**
     * Download a specific document for an application.
     */
    public function downloadDocument($id)
    {
        $document = ApplicationDocument::findOrFail($id);

        if (Storage::disk('public')->exists($document->path)) {
            return Storage::disk('public')->download($document->path, $document->file_name);
        }

        return redirect()->back()->with('error', 'Document not found.');
    }
}