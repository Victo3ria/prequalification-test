<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier; // Ensure your Supplier model exists and is correctly configured

class AdminController extends Controller
{
    /**
     * Display the admin dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function dashboard()
    {
        try {
            // Fetch the supplier data with a status filter.
            // This assumes your database has a 'suppliers' table with a 'status' column.
            $pendingSuppliers = Supplier::where('status', 'pending')->get();
            $approvedSuppliers = Supplier::where('status', 'approved')->get();
            $rejectedSuppliers = Supplier::where('status', 'rejected')->get();
            
            // Return the admin dashboard view with the fetched data
            return view('admin-dashboard', [
                'pendingSuppliers' => $pendingSuppliers,
                'approvedSuppliers' => $approvedSuppliers,
                'rejectedSuppliers' => $rejectedSuppliers,
            ]);
        } catch (\Exception $e) {
            // Catch any database or other errors.
            // Log the error message to the Laravel log file for debugging.
            \Log::error('Dashboard data load failed: ' . $e->getMessage());

            // Return the view, but this time pass a clear error message.
            return view('admin-dashboard', [
                'pendingSuppliers' => collect(),
                'approvedSuppliers' => collect(),
                'rejectedSuppliers' => collect(),
                'error' => 'Failed to load data. Please check the application logs for more details.',
            ]);
        }
    }
}
