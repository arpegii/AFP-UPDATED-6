<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function show()
    {
        return view('auth');
    }

    // LOGIN
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            // ✅ Regenerate session to prevent fixation
            $request->session()->regenerate();

        // ✅ Redirect to documents list
        return redirect()->route('document.index');
        }

        return back()->withErrors([
            'email' => 'Invalid email or password',
        ]);
    }

    // SIGNUP
    public function signup(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // 🔥 Single hash
            'unit' => $request->unit, // <- send the unit

        ]);

        Auth::login($user);

        $user->sendEmailVerificationNotification();

        return redirect()->route('auth.form')->with('resent', true);
    }

    // LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('auth.form');
    }
}
