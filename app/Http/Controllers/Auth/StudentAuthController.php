<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class StudentAuthController extends Controller
{
    public function showRegister()
    {
        if (session('student_logged_in')) {
            return redirect()->route('dashboard');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'student_id' => 'required|string|unique:students,student_id|max:20',
            'email' => 'required|email|unique:students,email',
            'phone' => 'required|string|unique:students,phone|min:10|max:15',
            'password' => 'required|string|min:6|confirmed',
            'hostel_block' => 'required|string|max:5',
            'floor_number' => 'required|string|max:10',
            'room_number' => 'required|string|max:10',
        ]);

        $student = Student::create([
            'name' => $request->name,
            'student_id' => strtoupper($request->student_id),
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'hostel_block' => strtoupper($request->hostel_block),
            'floor_number' => $request->floor_number,
            'room_number' => $request->room_number,
            'mess_balance' => 0,
        ]);

        session([
            'student_logged_in' => true,
            'student_id' => $student->id,
            'student_name' => $student->name,
            'student_uid' => $student->student_id,
        ]);

        return redirect()->route('dashboard')->with('success', 'Welcome to Mess Management System, ' . $student->name . '!');
    }

    public function showLogin()
    {
        if (session('student_logged_in')) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'identifier' => 'required|string',
            'password' => 'required|string',
        ]);

        $identifier = $request->identifier;

        // Try finding by student_id, email, or phone
        $student = Student::where('student_id', $identifier)
            ->orWhere('email', $identifier)
            ->orWhere('phone', $identifier)
            ->first();

        if (!$student || !Hash::check($request->password, $student->password)) {
            return back()->withErrors(['identifier' => 'Invalid credentials. Try your Student ID, email, or phone number.'])->withInput();
        }

        if (!$student->is_active) {
            return back()->withErrors(['identifier' => 'Your account has been deactivated. Contact administration.']);
        }

        session([
            'student_logged_in' => true,
            'student_id' => $student->id,
            'student_name' => $student->name,
            'student_uid' => $student->student_id,
        ]);

        return redirect()->route('dashboard')->with('success', 'Welcome back, ' . $student->name . '!');
    }

    public function logout()
    {
        session()->forget(['student_logged_in', 'student_id', 'student_name', 'student_uid']);
        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }
}