<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrequalificationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// --- NEW MULTI-STEP APPLICATION ROUTES ---

// The main landing page for the prequalification process.
// This page shows the prerequisite checklist.
Route::get('/', [PrequalificationController::class, 'showPrerequisitePage'])->name('prequalification.prerequisites');


// Step 1: Show the personal information form
Route::get('/prequalification/step-1', [PrequalificationController::class, 'showStep1Form'])->name('prequalification.step1');
// Step 1: Store personal information in the session
Route::post('/prequalification/step-1', [PrequalificationController::class, 'storeStep1'])->name('prequalification.store.step1');


// Step 2: Show the company information form
Route::get('/prequalification/step-2', [PrequalificationController::class, 'showStep2Form'])->name('prequalification.step2');
// Step 2: Store company information in the session
Route::post('/prequalification/step-2', [PrequalificationController::class, 'storeStep2'])->name('prequalification.store.step2');


// Step 3: Show the document upload form (final step)
Route::get('/prequalification/step-3', [PrequalificationController::class, 'showStep3Form'])->name('prequalification.step3');
// Final submission: Handle all data and save to the database
// This route now also TRIGGERS THE APPLICATION RECEIVED EMAIL.
Route::post('/prequalification/submit', [PrequalificationController::class, 'submitApplication'])->name('prequalification.submit');


// --- YOUR EXISTING ROUTES (MODIFIED/KEPT) ---

// Show the success page after submission
Route::get('/success', [PrequalificationController::class, 'showSuccessPage'])->name('prequalification.success');

// Show the form to track an application
Route::get('/track-application', [PrequalificationController::class, 'showTrackApplicationForm'])->name('prequalification.track');

// 💡 NEW ROUTE: View applications by email 
Route::get('/view-applications-by-email', [PrequalificationController::class, 'viewApplicationsByEmail'])->name('prequalification.track.view');

// View applications by email (old POST route - you can remove if not in use)
Route::post('/view-applications', [PrequalificationController::class, 'viewApplicationsByEmail'])->name('prequalification.supplier.applications');

// Download a document
Route::get('/download-document/{id}', [PrequalificationController::class, 'downloadDocument'])->name('prequalification.download.document');

// Route for redirecting /admin to /admin-dashboard
Route::get('/admin', function () {
    return redirect()->route('admin.dashboard');
});

// Admin Dashboard Routes
Route::get('/admin-dashboard', [PrequalificationController::class, 'showAdminDashboard'])->name('admin.dashboard');

// Route for reviewing a single application
Route::get('/review-application/{id}', [PrequalificationController::class, 'reviewApplication'])->name('prequalification.details');

// New route to handle both approval and rejection
// This route now also TRIGGERS THE APPROVAL/DENIAL EMAIL.
Route::put('/update-status/{id}', [PrequalificationController::class, 'updateStatus'])->name('prequalification.update.status');