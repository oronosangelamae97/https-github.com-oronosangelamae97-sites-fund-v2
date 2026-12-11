<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;

class StudentDashboardController extends Controller
{
    // Show the Student Login form
    public function showLogin()
    {
        return view('auth.student-login');
    }

    // Login using School ID + Password
    public function login(Request $request)
    {
        $request->validate([
            'school_id' => 'required',
            'password' => 'required',
        ]);

        // 1. Find the student by School ID - created in StudentRegistrationController
        $student = Student::where('school_id', $request->school_id)->first();

        if (!$student) {
            return back()->withErrors(['school_id' => 'No student found with this School ID. Please register first.']);
        }

        // 2. Get the linked User account - created in StudentRegistrationController
        $user = $student->user;

        if (!$user) {
            return back()->withErrors(['school_id' => 'This student has no User account.']);
        }

        // 3. Attempt login using email from User + password from form
        if (Auth::attempt(['email' => $user->email, 'password' => $request->password])) {
            $request->session()->regenerate();
            return redirect()->route('student-dashboard');
        }

        return back()->withErrors(['password' => 'Incorrect Password.']);
    }

    // Student Dashboard - view payment records
    public function index()
    {
        if (!Auth::check() || Auth::user()->role !== 'student') {
            return redirect()->route('student-login');
        }

        $student = Student::with('payments')->where('user_id', Auth::id())->first();

        if (!$student) {
            return redirect()->route('student-login')->withErrors(['school_id' => 'Student record not found.']);
        }

        $totalPaid = $student->payments->sum('amount');

        return view('student.dashboard', compact('student', 'totalPaid'));
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('student-login');
    }
}