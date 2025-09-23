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

// Main Prequalification Routes
Route::get('/', function () {
    return redirect()->route('prequalification.form');
});

// Show the main application form
Route::get('/prequalification-applications', [PrequalificationController::class, 'showPrequalificationForm'])->name('prequalification.form');

// Handle the form submission
Route::post('/supplier-applications', [PrequalificationController::class, 'submitApplication'])->name('prequalification.store');

// Show the success page after submission
Route::get('/success', [PrequalificationController::class, 'showSuccessPage'])->name('prequalification.success');

// Show the form to track an application
Route::get('/track-application', [PrequalificationController::class, 'showTrackApplicationForm'])->name('prequalification.track');

// View applications by email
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
Route::put('/update-status/{id}', [PrequalificationController::class, 'updateStatus'])->name('prequalification.update.status');
