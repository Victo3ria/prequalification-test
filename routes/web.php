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

// Existing routes can stay here...

Route::get('/prequalification-applications', [PrequalificationController::class, 'showApplicationForm'])->name('prequalification.show');
Route::post('/prequalification-applications', [PrequalificationController::class, 'storeApplication'])->name('prequalification.store');
Route::post('/prequalification-applications/{application}/approve', [PrequalificationController::class, 'approveApplication'])->name('prequalification.approve');
Route::post('/prequalification-applications/{application}/reject', [PrequalificationController::class, 'rejectApplication'])->name('prequalification.reject');

// The specific "pending" route must come BEFORE the general "detailed" route.
Route::get('/prequalification-applications/pending', [PrequalificationController::class, 'showPendingApplications'])->name('prequalification.pending');
Route::get('/prequalification-applications/{application}', [PrequalificationController::class, 'showDetailedApplication'])->name('prequalification.show.detailed');
