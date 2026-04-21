<?php

namespace App\Http\Controllers;

use App\Mail\OtpMail;
use App\Mail\WelcomeMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;


class AuthController extends Controller
{

function generateOtp()
{
    return rand(100000, 999999);
}

   public function signup(Request $request)
{
    try {

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'mobile_number' => 'required|digits:10|unique:users,mobile_number',
            'date_of_birth' => 'required|date',
        ]);

         $otp = rand(100000, 999999);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->mobile_number = $request->mobile_number;
        $user->date_of_birth = $request->date_of_birth;
        $user->user_type = 'student';
        $user->password = Carbon::parse($request->date_of_birth)->format('d-m-Y');
        $user->otp = $otp;
        $user->otp_expires_at = now()->addMinutes(5);
        $user->save();
        $user->assignRole('student');

         Mail::to($user->email)->send(new OtpMail($otp));
        //  Mail::to($user->email)->send(new WelcomeMail($user));

        return redirect('/otp-verification')
    ->with('message', 'Please Check youer Email. Verify Your OTP')
    ->with('user_id', $user->id);

    } catch (\Illuminate\Validation\ValidationException $e) {

        Log::warning('Signup Validation Failed', [
            'errors' => $e->errors(),
            'message' => $e->getMessage(),
            'input' => $request->except(['password']),
        ]);

        return back()->withErrors($e->validator)->withInput();

    } catch (\Exception $e) {

        Log::error('Signup Error', [
            'message' => $e->getMessage(),
            'input' => $request->except(['password']),
        ]);

        return back()->with('error', 'Something went wrong. Please try again.')->withInput();
    }
}

    public function verifyOtp(Request $request)
{

    $request->validate([
        'user_id' => 'required',
        'otp'     => 'required'
    ]);

    $user = User::find($request->user_id);

    if ($user->otp !== $request->otp) {
        return redirect('/otp-verification')->with('message', 'Invalid OTP...');
    }

    if (now()->gt($user->otp_expires_at)) {
        return redirect('/otp-verification')->with('message', 'OTP Expired...');
    }

    $user->update([
        'otp_verfication_status' => 'verified',
        'otp' => null,
        'otp_expires_at' => null
    ]);

            Mail::to($user->email)->send(new WelcomeMail($user));

    // Auto login
    // Auth::login($user);

    // return response()->json([
    //     'status' => true,
    //     'message' => 'OTP verified successfully'
    // ]);

    return redirect('/')->with('message', 'User Registered Successfully. Please Login...');
}

public function resendOtp(Request $request)
{
    $request->validate([
        'user_id' => 'required'
    ]);

    $user = User::find($request->user_id);

    $otp = rand(100000, 999999);

    $user->update([
        'otp' => $otp,
        'otp_expires_at' => now()->addMinutes(5)
    ]);

    Mail::to($user->email)->send(new OtpMail($otp));

    return redirect('/otp-verification')
    ->with('message', 'OTP Resend Successfully. Verify Your OTP')
    ->with('user_id', $user->id);
}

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
            // if (Auth::attempt($credentials)) {
            //     $user = Auth::user();
            //     $role = $user->getRoleNames()->first();



            //     if($role == 'super-admin' || $role == 'super admin' || $role == 'staff')
            //         {
            //             return redirect('/admin/admin-dashboard')->with('message', 'User Login Successfully...');
            //         }
            //         else
            //         {
            //             if($user->user_type == 'student' && $user->otp_verfication_status == 'verified')
            //                 {
            //                     return redirect('/student/student-dashboard')->with('message', 'User Login Successfully...');
            //                 }
            //                 else
            //                 {
            //                     return redirect('/')->with('message', 'Your Account Not Verified. Please Contact Administration');
            //                 }
            //         }


            // }

            if (Auth::attempt($credentials)) {

    $user = Auth::user();
    $role = $user->getRoleNames()->first();

    // 🚨 Block unverified students BEFORE redirect
    if ($user->user_type === 'student' && $user->otp_verfication_status !== 'verified') {

        Auth::logout();

        return redirect('/')
            ->with('error', 'Please verify your OTP before login.');
    }

    // ✅ Admin / Staff
    if (in_array($role, ['super-admin', 'staff', 'agent'])) {
        return redirect('/admin/admin-dashboard')
            ->with('message', 'User Login Successfully...');
    }

    // ✅ Student
    if ($user->user_type === 'student') {
        return redirect('/student/student-dashboard')
            ->with('message', 'User Login Successfully...');
    }

    // ✅ Default fallback
    return redirect('/')
        ->with('message', 'User Login Successfully...');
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

    public function otpVerificationViewPage()
    {
        return view('pages.auth.otp_verification');
    }
}