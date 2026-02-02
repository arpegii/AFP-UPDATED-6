<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;

class ResetPasswordController extends Controller
{
    // Show the reset password form
    public function showResetForm(Request $request, $token = null)
    {
        return view('auth.reset-password-email')->with([
            'token' => $token,
            'email' => $request->email
        ]);
    }

    // Handle password reset
    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                // Hash and save new password
                $user->password = Hash::make($password);
                $user->setRememberToken(Str::random(60));
                $user->save();
            }
        );

        // Return JSON for AJAX requests
        if ($request->wantsJson()) {
            return $status === Password::PASSWORD_RESET
                ? response()->json(['message' => 'Your password has been reset successfully.'], 200)
                : response()->json(['errors' => ['email' => [__($status)]]], 422);
        }

        // Fallback for normal form submission
        return $status === Password::PASSWORD_RESET
            ? redirect()->route('auth.form')->with('success', 'Your password has been reset successfully.')
            : back()->withErrors(['email' => __($status)]);
    }
}
