<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MessMenu;
use Illuminate\Http\Request;

class MessMenuController extends Controller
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
        $menus = MessMenu::orderBy('date', 'desc')->orderByRaw("CASE meal_type WHEN 'breakfast' THEN 1 WHEN 'lunch' THEN 2 WHEN 'snacks' THEN 3 WHEN 'dinner' THEN 4 END")->paginate(15);
        return view('admin.menu.index', compact('menus'));
    }

    public function create()
    {
        if ($redirect = $this->authCheck()) return $redirect;
        return view('admin.menu.create');
    }

    public function store(Request $request)
    {
        if ($redirect = $this->authCheck()) return $redirect;

        $request->validate([
            'date' => 'required|date',
            'meal_type' => 'required|in:breakfast,lunch,snacks,dinner',
            'items' => 'required|string',
            'price' => 'required|numeric|min:0',
            'special_note' => 'nullable|string|max:255',
        ]);

        $itemsArray = array_filter(array_map('trim', explode(',', $request->items)));

        MessMenu::create([
            'date' => $request->date,
            'day_of_week' => \Carbon\Carbon::parse($request->date)->format('l'),
            'meal_type' => $request->meal_type,
            'items' => array_values($itemsArray),
            'price' => $request->price,
            'is_available' => $request->has('is_available'),
            'special_note' => $request->special_note,
        ]);

        return redirect()->route('admin.menu.index')->with('success', 'Menu item added successfully!');
    }

    public function edit($id)
    {
        if ($redirect = $this->authCheck()) return $redirect;
        $menu = MessMenu::findOrFail($id);
        return view('admin.menu.edit', compact('menu'));
    }

    public function update(Request $request, $id)
    {
        if ($redirect = $this->authCheck()) return $redirect;

        $request->validate([
            'date' => 'required|date',
            'meal_type' => 'required|in:breakfast,lunch,snacks,dinner',
            'items' => 'required|string',
            'price' => 'required|numeric|min:0',
            'special_note' => 'nullable|string|max:255',
        ]);

        $menu = MessMenu::findOrFail($id);
        $itemsArray = array_filter(array_map('trim', explode(',', $request->items)));

        $menu->update([
            'date' => $request->date,
            'day_of_week' => \Carbon\Carbon::parse($request->date)->format('l'),
            'meal_type' => $request->meal_type,
            'items' => array_values($itemsArray),
            'price' => $request->price,
            'is_available' => $request->has('is_available'),
            'special_note' => $request->special_note,
        ]);

        return redirect()->route('admin.menu.index')->with('success', 'Menu updated successfully!');
    }

    public function destroy($id)
    {
        if ($redirect = $this->authCheck()) return $redirect;
        MessMenu::findOrFail($id)->delete();
        return redirect()->route('admin.menu.index')->with('success', 'Menu item deleted.');
    }
}