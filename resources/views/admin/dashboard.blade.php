@extends('layouts.admin')
@section('title', 'Admin Dashboard - MessMate')
@section('page-title', 'Dashboard')
@section('content')
<!-- KPI Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-orange-500">
        <div class="flex justify-between items-center">
            <div><p class="text-gray-500 text-sm">Total Students</p><p class="text-3xl font-bold">{{ $totalStudents }}</p></div>
            <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center"><i class="fas fa-users text-orange-500 text-xl"></i></div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500">
        <div class="flex justify-between items-center">
            <div><p class="text-gray-500 text-sm">Today's Orders</p><p class="text-3xl font-bold">{{ $todayOrders }}</p></div>
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center"><i class="fas fa-shopping-bag text-blue-500 text-xl"></i></div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500">
        <div class="flex justify-between items-center">
            <div><p class="text-gray-500 text-sm">Today's Revenue</p><p class="text-3xl font-bold">₹{{ number_format($todayRevenue, 0) }}</p></div>
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center"><i class="fas fa-rupee-sign text-green-500 text-xl"></i></div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-yellow-500">
        <div class="flex justify-between items-center">
            <div><p class="text-gray-500 text-sm">Ready for Pickup</p><p class="text-3xl font-bold">{{ $readyOrders }}</p></div>
            <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center"><i class="fas fa-bell text-yellow-500 text-xl"></i></div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex justify-between items-center mb-3">
            <p class="text-gray-500 text-sm">Total Revenue</p>
            <p class="text-2xl font-bold text-green-600">₹{{ number_format($totalRevenue, 0) }}</p>
        </div>
        <div class="flex justify-between items-center">
            <p class="text-gray-500 text-sm">Today's Menu Items</p>
            <p class="text-2xl font-bold text-orange-500">{{ $todayMenuCount }}</p>
        </div>
    </div>
    <!-- Orders by Meal -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="font-bold text-gray-700 mb-4">Today's Orders by Meal</h3>
        <div class="space-y-3">
            @foreach(['breakfast' => '🌅', 'lunch' => '☀️', 'snacks' => '🍪', 'dinner' => '🌙'] as $meal => $icon)
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <span>{{ $icon }}</span>
                    <span class="capitalize text-sm text-gray-700">{{ $meal }}</span>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="w-32 bg-gray-200 rounded-full h-2">
                        @php $count = $ordersByMeal[$meal] ?? 0; $max = $todayOrders > 0 ? $todayOrders : 1; @endphp
                        <div class="bg-orange-500 h-2 rounded-full" style="width:{{ min(100, ($count/$max)*100) }}%"></div>
                    </div>
                    <span class="text-sm font-bold text-gray-700">{{ $count }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="flex justify-between items-center p-6 border-b">
        <h2 class="font-bold text-gray-800">Recent Orders</h2>
        <a href="{{ route('admin.orders.index') }}" class="text-orange-500 text-sm hover:underline">View All →</a>
    </div>
    <table class="min-w-full">
        <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
            <tr>
                <th class="px-6 py-3 text-left">Order</th>
                <th class="px-6 py-3 text-left">Student</th>
                <th class="px-6 py-3 text-left">Meal</th>
                <th class="px-6 py-3 text-left">Slot</th>
                <th class="px-6 py-3 text-left">Amount</th>
                <th class="px-6 py-3 text-left">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($recentOrders as $order)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 text-sm font-mono">{{ $order->order_number }}</td>
                <td class="px-6 py-4 text-sm">{{ $order->student->name ?? 'N/A' }}</td>
                <td class="px-6 py-4 text-sm capitalize">{{ $order->meal_type }}</td>
                <td class="px-6 py-4 text-sm">{{ $order->timeSlot ? $order->timeSlot->display_time : 'N/A' }}</td>
                <td class="px-6 py-4 text-sm font-bold">₹{{ number_format($order->total_amount, 2) }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-{{ $order->status_color }}-100 text-{{ $order->status_color }}-700">{{ $order->status_label }}</span>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-6 py-8 text-center text-gray-400">No orders yet today</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
