<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Log;

class AuthController extends Controller
{
    public function signin(Request $request)
    {

        try {
            // Validate input
            $request->validate([
                'email' => 'required|email',
                'password' => 'required'
            ]);

            $credentials = [
                'email' => $request->email,
                'password' => $request->password,
            ];

            // Attempt authentication
            if (Auth::attempt($credentials)) {
                $user = Auth::user();
                // $role = $user->getRoleNames()->first();
                return redirect('/dashboard')->with('message', 'User Login Successfully...');

            }

            return back()->with('error', 'Credentials are incorrect...');
        } catch (\Exception $e) {
            // Log error (optional)
            Log::error('Login error: ' . $e->getMessage());

            return back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }

    public function store(Request $request)
    {

        try {
            // Validate the request data
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'mobile_number' => 'required|string|max:15',
                'password' => 'required|string|min:8',
            ]);

            // Create a new user
            $users = new User();
            $users->name = $validatedData['name'];
            $users->email = $validatedData['email'];
            $users->mobile_number = $validatedData['mobile_number'];
            $users->password = Hash::make($validatedData['password']);
            $users->branch_id = $request->branch_id;
            $users->save();


            $users->syncRoles([$request->role]);

            return response()->json(
                [
                    'status' => 'success',
                    'message' => 'User Created Successfully'
                ],
                201
            );
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(
                [
                    'status' => 'error',
                    'message' => 'Validation Error',
                    'errors' => $e->errors()
                ],
                422
            );
        } catch (\Exception $e) {
            return response()->json(
                [
                    'status' => 'error',
                    'message' => 'An unexpected error occurred. Please try again later.',
                ],
                500
            );
        }
    }
}