<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use App\Models\Student;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('fund.index');
        }
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('fund.index'));
        }

        return back()->withErrors([
            'email' => 'Invalid admin email or password.',
        ])->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    // Show forgot password page
    public function showForgotPassword(): View
    {
        return view('student-forgot-password');
    }

    // Reset password using School ID - password is in USERS table, not STUDENTS
    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'school_id' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $student = Student::where('school_id', $request->school_id)->first();

        if (!$student) {
            return back()->withErrors(['school_id' => 'School ID not found.'])->withInput();
        }

        // Kunin yung linked User account
        $user = $student->user;

        if (!$user) {
            return back()->withErrors(['school_id' => 'No user account found for this School ID. Please contact the officer.'])->withInput();
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return redirect('/student-login')->with('success', 'Password reset successfully! You can now login.');
    }
}