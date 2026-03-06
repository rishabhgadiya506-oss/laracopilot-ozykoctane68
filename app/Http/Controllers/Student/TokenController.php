<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Order;

class TokenController extends Controller
{
    public function show($orderId)
    {
        if (!session('student_logged_in')) {
            return redirect()->route('login');
        }

        $order = Order::where('id', $orderId)
            ->where('student_id', session('student_id'))
            ->whereIn('status', ['confirmed', 'ready', 'collected'])
            ->with(['timeSlot', 'items', 'student'])
            ->firstOrFail();

        return view('student.token', compact('order'));
    }

    public function download($orderId)
    {
        if (!session('student_logged_in')) {
            return redirect()->route('login');
        }

        $order = Order::where('id', $orderId)
            ->where('student_id', session('student_id'))
            ->firstOrFail();

        return redirect()->route('token.show', $orderId)->with('info', 'Use browser print to save as PDF.');
    }
}