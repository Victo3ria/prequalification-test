<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest; // Import the correct form request
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Store a newly created user in the database.
     */
    public function store(StoreUserRequest $request)
    {
        // Get validated data from the request
        $validatedData = $request->validated();

        // Hash the password for security
        $validatedData['password'] = Hash::make($validatedData['password']);

        // Create the user
        $user = User::create($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'User created successfully.',
            'user' => $user
        ], 201);
    }
}
