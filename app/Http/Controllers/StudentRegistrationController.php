<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class StudentRegistrationController extends Controller
{
    public function create()
    {
        return view('auth.student-register');
    }

    public function store(Request $request)
    {
        
        $existing = Student::where('email', $request->email)
            ->orWhere('school_id', $request->school_id)
            ->first();

        if ($existing) {
            return back()->withErrors([
                'email' => 'You are already registered! Please login with your account.',
            ])->withInput();
        }

        $data = $request->validate([
            'school_id' => 'required|string|max:50|unique:students,school_id',
            'last_name' => 'required|string|max:100',
            'first_name' => 'required|string|max:100',
            'middle_name' => 'nullable|string|max:100',
            'extension' => 'nullable|string|max:20',
            'course' => 'required|string',
            'year_level' => 'required|string',
            'section' => 'nullable|string|max:50',
            'email' => 'required|email|unique:students,email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'academic_year_id' => 'required',
        ], [
            // Custom message toag duplicate
            'school_id.unique' => 'You are already registered with this School ID! Please login.',
            'email.unique' => 'You are already registered with this email! Please login.',
        ]);

        // BSIT ONLY - course_id 1 = BSIT
        $courseId = 1;

        // FIX: year_level column only accepts 1,2,3,4 - not "1st Year"
        $yearLevelMap = [
            '1st Year' => 1,
            '2nd Year' => 2,
            '3rd Year' => 3,
            '4th Year' => 4,
            '1' => 1,
            '2' => 2,
            '3' => 3,
            '4' => 4,
        ];
        $yearLevel = $yearLevelMap[$data['year_level']] ?? 1;

        // Build full_name
        $middleInitial = $data['middle_name'] ? ' ' . strtoupper(substr($data['middle_name'], 0, 1)) . '.' : '';
        $extensionPart = $data['extension'] ? ' ' . $data['extension'] : '';
        $fullName = $data['first_name'] . $middleInitial . ' ' . $data['last_name'] . $extensionPart;

        // Build course_year_section for display: BSIT 1st Year - A
        $courseYearSection = 'BSIT ' . $data['year_level'];
        if (!empty($data['section'])) {
            $courseYearSection .= ' - ' . $data['section'];
        }

        // Create User first
        $user = User::create([
            'name' => $fullName,
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'student',
        ]);

        // Create Student linked to User
        Student::create([
            'user_id' => $user->id,
            'academic_year_id' => $data['academic_year_id'],
            'school_id' => $data['school_id'],
            'last_name' => $data['last_name'],
            'first_name' => $data['first_name'],
            'middle_name' => $data['middle_name'],
            'extension' => $data['extension'],
            'course_id' => $courseId,
            'year_level' => $yearLevel,
            'section' => $data['section'],
            'full_name' => $fullName,
            'course_year_section' => $courseYearSection,
            'email' => $data['email'],
            'status' => 'active',
            'is_retained' => false,
        ]);

        // Redirect to STUDENT login, not officer login
return redirect()->route('student-login')->with('success', 'Registration successful! Please login with your School ID.');
    }
}