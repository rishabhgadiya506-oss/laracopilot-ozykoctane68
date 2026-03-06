<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentManagementController extends Controller
{
    private function authCheck()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        return null;
    }

    public function index()
    {
        if ($redirect = $this->authCheck()) return $redirect;

        $students = Student::withCount('orders')->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.students.index', compact('students'));
    }

    public function show($id)
    {
        if ($redirect = $this->authCheck()) return $redirect;

        $student = Student::with(['orders' => function ($q) {
            $q->with('timeSlot')->orderBy('created_at', 'desc')->take(10);
        }])->findOrFail($id);

        return view('admin.students.show', compact('student'));
    }

    public function updateBalance(Request $request, $id)
    {
        if ($redirect = $this->authCheck()) return $redirect;

        $request->validate([
            'amount' => 'required|numeric',
            'action' => 'required|in:add,deduct',
        ]);

        $student = Student::findOrFail($id);
        if ($request->action === 'add') {
            $student->increment('mess_balance', abs($request->amount));
        } else {
            $student->decrement('mess_balance', abs($request->amount));
        }

        return back()->with('success', 'Mess balance updated successfully!');
    }
}