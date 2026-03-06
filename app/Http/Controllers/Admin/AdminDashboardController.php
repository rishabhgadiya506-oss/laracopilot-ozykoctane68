<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Student;
use App\Models\MessMenu;
use App\Models\TimeSlot;
use App\Models\Payment;

class AdminDashboardController extends Controller
{
    public function index()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $totalStudents = Student::count();
        $todayOrders = Order::whereDate('created_at', today())->count();
        $todayRevenue = Payment::whereDate('created_at', today())->where('payment_status', 'success')->sum('amount');
        $pendingOrders = Order::where('status', 'confirmed')->count();
        $readyOrders = Order::where('status', 'ready')->count();
        $totalRevenue = Payment::where('payment_status', 'success')->sum('amount');
        $recentOrders = Order::with(['student', 'timeSlot'])->orderBy('created_at', 'desc')->take(10)->get();
        $todayMenuCount = MessMenu::today()->count();
        $ordersByMeal = Order::whereDate('created_at', today())
            ->selectRaw('meal_type, COUNT(*) as count')
            ->groupBy('meal_type')
            ->pluck('count', 'meal_type');

        return view('admin.dashboard', compact(
            'totalStudents', 'todayOrders', 'todayRevenue', 'pendingOrders',
            'readyOrders', 'totalRevenue', 'recentOrders', 'todayMenuCount', 'ordersByMeal'
        ));
    }
}