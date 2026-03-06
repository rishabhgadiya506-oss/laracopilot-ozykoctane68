<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\MessMenu;
use App\Models\TimeSlot;
use App\Models\Student;
use Illuminate\Http\Request;

class OrderController extends Controller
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

        $orders = Order::where('student_id', session('student_id'))
            ->with(['timeSlot', 'items', 'payment'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('student.orders.index', compact('orders'));
    }

    public function create()
    {
        if ($redirect = $this->authCheck()) return $redirect;

        $todayMenu = MessMenu::today()->available()
            ->orderByRaw("CASE meal_type WHEN 'breakfast' THEN 1 WHEN 'lunch' THEN 2 WHEN 'snacks' THEN 3 WHEN 'dinner' THEN 4 END")
            ->get()
            ->groupBy('meal_type');

        $timeSlots = TimeSlot::where('is_active', true)
            ->orderBy('start_time')
            ->get()
            ->groupBy('meal_type');

        $student = Student::findOrFail(session('student_id'));

        return view('student.orders.create', compact('todayMenu', 'timeSlots', 'student'));
    }

    public function store(Request $request)
    {
        if ($redirect = $this->authCheck()) return $redirect;

        $request->validate([
            'meal_type' => 'required|in:breakfast,lunch,snacks,dinner',
            'time_slot_id' => 'required|exists:time_slots,id',
            'pickup_location' => 'required|in:mess_hall,hostel_floor,classroom',
            'pickup_details' => 'nullable|string|max:255',
            'menu_items' => 'required|array|min:1',
            'menu_items.*' => 'exists:mess_menus,id',
        ]);

        // Check slot availability
        $slot = TimeSlot::findOrFail($request->time_slot_id);
        if ($slot->is_full) {
            return back()->withErrors(['time_slot_id' => 'This time slot is full. Please choose another slot.'])->withInput();
        }

        // Calculate total
        $menuItems = MessMenu::whereIn('id', $request->menu_items)->get();
        $total = $menuItems->sum('price');

        $order = Order::create([
            'student_id' => session('student_id'),
            'time_slot_id' => $request->time_slot_id,
            'meal_type' => $request->meal_type,
            'pickup_location' => $request->pickup_location,
            'pickup_details' => $request->pickup_details,
            'total_amount' => $total,
            'status' => 'pending',
            'special_instructions' => $request->special_instructions,
        ]);

        foreach ($menuItems as $menu) {
            OrderItem::create([
                'order_id' => $order->id,
                'mess_menu_id' => $menu->id,
                'item_name' => implode(', ', $menu->items),
                'quantity' => 1,
                'price' => $menu->price,
            ]);
        }

        return redirect()->route('payment.show', $order->id);
    }

    public function show($id)
    {
        if ($redirect = $this->authCheck()) return $redirect;

        $order = Order::where('id', $id)
            ->where('student_id', session('student_id'))
            ->with(['timeSlot', 'items', 'payment'])
            ->firstOrFail();

        return view('student.orders.show', compact('order'));
    }

    public function cancel($id)
    {
        if ($redirect = $this->authCheck()) return $redirect;

        $order = Order::where('id', $id)
            ->where('student_id', session('student_id'))
            ->where('status', 'pending')
            ->firstOrFail();

        $order->update(['status' => 'cancelled']);
        return redirect()->route('order.index')->with('success', 'Order cancelled successfully.');
    }

    public function checkSlots(Request $request)
    {
        $mealType = $request->get('meal_type');
        $slots = TimeSlot::where('meal_type', $mealType)
            ->where('is_active', true)
            ->orderBy('start_time')
            ->get()
            ->map(function ($slot) {
                return [
                    'id' => $slot->id,
                    'display_time' => $slot->display_time,
                    'available_spots' => $slot->available_spots,
                    'is_full' => $slot->is_full,
                    'max_capacity' => $slot->max_capacity,
                ];
            });

        return response()->json($slots);
    }
}