<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderManagementController extends Controller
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

        $orders = Order::with(['student', 'timeSlot', 'payment'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        if ($redirect = $this->authCheck()) return $redirect;

        $order = Order::with(['student', 'timeSlot', 'items', 'payment'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, $id)
    {
        if ($redirect = $this->authCheck()) return $redirect;

        $request->validate([
            'status' => 'required|in:pending,confirmed,ready,collected,cancelled',
        ]);

        $order = Order::findOrFail($id);
        $data = ['status' => $request->status];
        if ($request->status === 'collected') {
            $data['collected_at'] = now();
        }
        $order->update($data);

        return back()->with('success', 'Order status updated to ' . ucfirst($request->status));
    }

    public function verifyToken(Request $request, $id)
    {
        if ($redirect = $this->authCheck()) return $redirect;

        $order = Order::with(['student', 'timeSlot', 'items'])->findOrFail($id);
        return view('admin.orders.verify', compact('order'));
    }
}