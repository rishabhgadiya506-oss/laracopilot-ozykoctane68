<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\MessMenu;
use Carbon\Carbon;

class MenuController extends Controller
{
    public function index()
    {
        if (!session('student_logged_in')) {
            return redirect()->route('login');
        }

        $weekMenu = [];
        for ($i = 0; $i < 7; $i++) {
            $date = Carbon::today()->addDays($i);
            $dayMenu = MessMenu::where('date', $date->toDateString())
                ->where('is_available', true)
                ->orderByRaw("CASE meal_type WHEN 'breakfast' THEN 1 WHEN 'lunch' THEN 2 WHEN 'snacks' THEN 3 WHEN 'dinner' THEN 4 END")
                ->get();
            if ($dayMenu->count() > 0) {
                $weekMenu[] = ['date' => $date, 'menus' => $dayMenu];
            }
        }

        return view('student.menu', compact('weekMenu'));
    }

    public function today()
    {
        if (!session('student_logged_in')) {
            return redirect()->route('login');
        }

        $todayMenu = MessMenu::today()->available()
            ->orderByRaw("CASE meal_type WHEN 'breakfast' THEN 1 WHEN 'lunch' THEN 2 WHEN 'snacks' THEN 3 WHEN 'dinner' THEN 4 END")
            ->get()
            ->groupBy('meal_type');

        return view('student.today-menu', compact('todayMenu'));
    }
}