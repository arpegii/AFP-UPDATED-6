<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Mail\PasswordChangeOTP;

class PasswordController extends Controller
{
    /**
     * Step 1: Validate current password and send OTP
     */
    public function update(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'new_password'     => ['required', 'confirmed', 'min:8'],
        ]);

        $user = Auth::user();

        // Verify current password
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Current password is incorrect.'
            ]);
        }

        // Generate 6-digit OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Store hashed OTP and hashed new password in DB
        DB::table('password_change_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token'      => Hash::make($otp),
                'new_pass'   => Hash::make($request->new_password),
                'created_at' => now(),
            ]
        );

        // Send OTP email
        Mail::to($user->email)->send(new PasswordChangeOTP($otp));

        return back()->with('otp_sent', true);
    }

    /**
     * Step 2: Verify OTP and update password
     */
public function verifyOtp(Request $request)
{
    $request->validate([
        'otp' => ['required', 'digits:6'],
    ]);

    $user = Auth::user();

    if (! $user) {
        return back()->withErrors([
            'otp' => 'You must be logged in to change password.'
        ]);
    }

    $tokenRecord = DB::table('password_change_tokens')
        ->where('email', $user->email)
        ->where('created_at', '>', now()->subMinutes(10))
        ->first();

    if (! $tokenRecord || ! Hash::check($request->otp, $tokenRecord->token)) {
        return back()->with('otp_failed', true); // <-- flash fail session instead of error redirect
    }

    // ✅ Update password
    $user->password = $tokenRecord->new_pass;
    $user->save();

    // ✅ Cleanup
    DB::table('password_change_tokens')->where('email', $user->email)->delete();

    // 🔹 Keep user logged in and show success modal
    return back()->with('password_updated', true);
}
}
