<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TimeSlot;
use Illuminate\Http\Request;

class TimeSlotController extends Controller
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
        $slots = TimeSlot::orderByRaw("CASE meal_type WHEN 'breakfast' THEN 1 WHEN 'lunch' THEN 2 WHEN 'snacks' THEN 3 WHEN 'dinner' THEN 4 END")->orderBy('start_time')->get()->groupBy('meal_type');
        return view('admin.slots.index', compact('slots'));
    }

    public function create()
    {
        if ($redirect = $this->authCheck()) return $redirect;
        return view('admin.slots.create');
    }

    public function store(Request $request)
    {
        if ($redirect = $this->authCheck()) return $redirect;

        $request->validate([
            'meal_type' => 'required|in:breakfast,lunch,snacks,dinner',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'max_capacity' => 'required|integer|min:1|max:500',
        ]);

        TimeSlot::create($request->only(['meal_type', 'start_time', 'end_time', 'max_capacity']) + ['is_active' => $request->has('is_active')]);
        return redirect()->route('admin.slots.index')->with('success', 'Time slot created!');
    }

    public function edit($id)
    {
        if ($redirect = $this->authCheck()) return $redirect;
        $slot = TimeSlot::findOrFail($id);
        return view('admin.slots.edit', compact('slot'));
    }

    public function update(Request $request, $id)
    {
        if ($redirect = $this->authCheck()) return $redirect;

        $request->validate([
            'meal_type' => 'required|in:breakfast,lunch,snacks,dinner',
            'start_time' => 'required',
            'end_time' => 'required',
            'max_capacity' => 'required|integer|min:1|max:500',
        ]);

        $slot = TimeSlot::findOrFail($id);
        $slot->update($request->only(['meal_type', 'start_time', 'end_time', 'max_capacity']) + ['is_active' => $request->has('is_active')]);
        return redirect()->route('admin.slots.index')->with('success', 'Time slot updated!');
    }

    public function destroy($id)
    {
        if ($redirect = $this->authCheck()) return $redirect;
        TimeSlot::findOrFail($id)->delete();
        return redirect()->route('admin.slots.index')->with('success', 'Time slot deleted.');
    }
}