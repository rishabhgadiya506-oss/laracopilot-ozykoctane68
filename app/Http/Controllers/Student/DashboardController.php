<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Order;
use App\Models\MessMenu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    private function authCheck()
    {
        if (!session('student_logged_in')) {
            return redirect()->route('login');
        }
        return null;
    }

    public function index()
    {
        if ($redirect = $this->authCheck()) return $redirect;

        $student = Student::findOrFail(session('student_id'));
        $todayOrders = Order::where('student_id', $student->id)
            ->whereDate('created_at', today())
            ->with(['timeSlot', 'items'])
            ->get();
        $totalOrders = Order::where('student_id', $student->id)->count();
        $todayMenu = MessMenu::today()->available()->orderByRaw("FIELD(meal_type, 'breakfast', 'lunch', 'snacks', 'dinner')")->get();
        $recentOrders = Order::where('student_id', $student->id)
            ->with(['timeSlot'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('student.dashboard', compact('student', 'todayOrders', 'totalOrders', 'todayMenu', 'recentOrders'));
    }

    public function profile()
    {
        if ($redirect = $this->authCheck()) return $redirect;
        $student = Student::findOrFail(session('student_id'));
        return view('student.profile', compact('student'));
    }

    public function updateProfile(Request $request)
    {
        if ($redirect = $this->authCheck()) return $redirect;

        $student = Student::findOrFail(session('student_id'));

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|min:10|max:15|unique:students,phone,' . $student->id,
            'hostel_block' => 'required|string|max:5',
            'floor_number' => 'required|string|max:10',
            'room_number' => 'required|string|max:10',
            'current_password' => 'nullable|string',
            'new_password' => 'nullable|string|min:6|confirmed',
        ]);

        $student->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'hostel_block' => strtoupper($request->hostel_block),
            'floor_number' => $request->floor_number,
            'room_number' => $request->room_number,
        ]);

        if ($request->filled('current_password') && $request->filled('new_password')) {
            if (!Hash::check($request->current_password, $student->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect.']);
            }
            $student->update(['password' => Hash::make($request->new_password)]);
        }

        session(['student_name' => $student->name]);
        return back()->with('success', 'Profile updated successfully!');
    }
}