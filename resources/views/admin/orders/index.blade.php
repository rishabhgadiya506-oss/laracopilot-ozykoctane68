@extends('layouts.admin')
@section('page-title', 'Order Management')
@section('content')
<div class="flex justify-between items-center mb-6">
    <div><h2 class="text-xl font-bold text-gray-800">All Orders</h2><p class="text-gray-500 text-sm">Manage and track student meal orders</p></div>
</div>
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="min-w-full">
        <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
            <tr>
                <th class="px-4 py-3 text-left">Order #</th>
                <th class="px-4 py-3 text-left">Student</th>
                <th class="px-4 py-3 text-left">Meal</th>
                <th class="px-4 py-3 text-left">Slot</th>
                <th class="px-4 py-3 text-left">Pickup</th>
                <th class="px-4 py-3 text-left">Amount</th>
                <th class="px-4 py-3 text-left">Status</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($orders as $order)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 text-xs font-mono">{{ $order->order_number }}</td>
                <td class="px-4 py-3">
                    <div class="text-sm font-semibold">{{ $order->student->name ?? 'N/A' }}</div>
                    <div class="text-xs text-gray-400">{{ $order->student->student_id ?? '' }}</div>
                </td>
                <td class="px-4 py-3 text-sm capitalize">{{ $order->meal_type }}</td>
                <td class="px-4 py-3 text-sm">{{ $order->timeSlot ? $order->timeSlot->display_time : 'N/A' }}</td>
                <td class="px-4 py-3 text-sm capitalize">{{ str_replace('_', ' ', $order->pickup_location) }}</td>
                <td class="px-4 py-3 text-sm font-bold">₹{{ number_format($order->total_amount, 2) }}</td>
                <td class="px-4 py-3">
                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-{{ $order->status_color }}-100 text-{{ $order->status_color }}-700">{{ $order->status_label }}</span>
                </td>
                <td class="px-4 py-3 text-right">
                    <a href="{{ route('admin.orders.show', $order->id) }}" class="text-blue-600 hover:underline text-sm">View</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="px-6 py-8 text-center text-gray-400">No orders found</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $orders->links() }}</div>
@endsection
