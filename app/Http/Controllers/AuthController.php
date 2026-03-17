<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Mail\WelcomeEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;

class AuthController extends Controller
{
    // Register
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'requires_password_change' => true, // Force password change
        ]);

        // Generate Laravel's built-in password reset token
        $token = Password::broker()->createToken($user);

        // Build the frontend URL
        $frontendUrl = env('FRONTEND_URL', 'http://localhost:3000');
        $resetLink = $frontendUrl . '/reset-password?token=' . $token . '&email=' . urlencode($user->email);

        // Send the email
        Mail::to($user->email)->send(new WelcomeEmail($user, $resetLink));

        return response()->json([
            'message' => 'Registration successful! Please check your email to change your password before logging in.',
        ], 201);
    }

    // Login
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        // Fetch user to check the flag before authenticating
        $user = User::where('email', $request->email)->first();

        // Check if user exists, password is correct, BUT they haven't changed it yet
        if ($user && Hash::check($request->password, $user->password)) {
            if ($user->requires_password_change) {
                return response()->json([
                    'error' => 'You must change your password via the link sent to your email before logging in.',
                ], 403);
            }
        }

        // Proceed with normal JWT login
        if (! $token = auth('api')->attempt($credentials)) {
            return response()->json([
                'error' => 'Invalid credentials',
            ], 401);
        }

        return response()->json([
            'token' => $token,
        ]);
    }

    // Handle Password Reset Submission
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'token' => 'required',
            'password' => 'required|min:6|confirmed', // Needs password_confirmation field from frontend
        ]);

        $status = Password::broker()->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'requires_password_change' => false // Clear the restriction
                ])->save();
            }
        );

        if ($status == Password::PASSWORD_RESET) {
            return response()->json(['message' => 'Password reset successfully. You can now log in.']);
        }

        return response()->json(['error' => __($status)], 400);
    }

    // Profile (Yahi wo missing function tha!)
    public function profile()
    {
        // Get the currently authenticated user
        $user = auth('api')->user();

        return response()->json($user);
    }
}