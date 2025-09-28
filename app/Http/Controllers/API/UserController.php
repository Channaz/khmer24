<?php

namespace App\Http\Controllers\API;

use App\Models\User;
use Illuminate\Http\Request;
use App\Trait\CustomFunction;
use App\Http\Controllers\Controller;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    use CustomFunction;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $users = User::all();
        return response()->json($users);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // 1. Validate the incoming request data.
            // Using a more specific ValidationException catch for better error handling.
            $validatedData = $request->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'phone_number' => 'required|string|min:10|max:12', // Changed to string as phone numbers can start with 0
                'email' => 'nullable|string|email|max:255|unique:tbl_user', // Assumed conventional table name
                'password' => 'required|string|min:6',
            ]);
        } catch (ValidationException $e) {
            // Return validation errors with a 422 Unprocessable Entity status code.
            // The `errors()` method on the exception provides the specific validation failures.
            return response()->json([
                'error' => 'Validation failed',
                'details' => $e->errors()
            ], 422);
        }

        // 2. Hash the password securely using Laravel's built-in Hash facade.
        // This is the most critical security improvement.
        $hashedPhoneNumber = $this->hash($validatedData['phone_number'], true);
        $hashedPassword = $this->hash($validatedData['password'], false);

        // 3. Create the user using the validated data and the secure hashed password.
        // We do not hash the phone number as it is not a secret.
        $user = User::create([
            'first_name' => $validatedData['first_name'],
            'last_name' => $validatedData['last_name'],
            'phone_number' => $hashedPhoneNumber,
            'email' => $validatedData['email'] ?? null,
            'password' => $hashedPassword,
            'auth_token' => md5(md5(md5($validatedData['phone_number'] . $validatedData['password']))), // Simple token generation
        ]);

        // 4. Return the newly created user as a JSON response with a 201 Created status code.
        return response()->json($user, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $user = User::find($id);
        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }
        return response()->json($user);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $auth_token = CustomFunction::getCookie($request, 'AUTH-TOKEN');
            $user = User::with('userInfo')->where('auth_token', $auth_token)->first();

            if (!$user) {
                return response()->json(['error' => 'User not found'], 404);
            }

            // Validate the request data
            $validatedData = $request->validate([
                'first_name' => 'sometimes|string|max:255',
                'last_name' => 'sometimes|string|max:255',
                'gender' => 'sometimes|in:male,female',
                'date_of_birth' => 'sometimes|date|before:today',
                'company' => 'sometimes|string|max:255',
                'email' => 'sometimes|email|max:255|unique:tbl_user,email,' . $user->user_id . ',user_id',
                'phone_numbers' => 'sometimes|array',
                'phone_numbers.*' => 'string|min:10|max:12',
                'province_id' => 'sometimes|integer|exists:tbl_geography,id_geography',
                'district_id' => 'sometimes|integer|exists:tbl_geography,id_geography',
                'commune_id' => 'sometimes|integer|exists:tbl_geography,id_geography',
                'village_id' => 'sometimes|integer|exists:tbl_geography,id_geography',
                'address' => 'sometimes|string|max:500',
                'update_ads' => 'sometimes|boolean',
            ]);

            // Update user info with validated data
            if ($user->userInfo) {
                $user->userInfo->update($validatedData);
            } else {
                // Create user info if it doesn't exist
                $user->userInfo()->create($validatedData);
            }

            // Reload the user with updated info
            $user->load('userInfo');

            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully',
                'data' => $user
            ], 200);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating the profile',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
