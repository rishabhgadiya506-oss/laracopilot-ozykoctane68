@extends('layouts.app')
@section('title', 'Dashboard - MessMate')
@section('content')
<!-- Welcome Banner -->
<div class="bg-gradient-to-r from-orange-500 to-red-600 rounded-2xl p-6 text-white mb-8">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
        <div>
            <h1 class="text-2xl font-bold">Good {{ now()->hour < 12 ? 'Morning' : (now()->hour < 18 ? 'Afternoon' : 'Evening') }}, {{ session('student_name') }}! 👋</h1>
            <p class="text-orange-100 mt-1">Student ID: {{ session('student_uid') }} | {{ now()->format('l, d M Y') }}</p>
        </div>
        <a href="{{ route('order.create') }}" class="mt-4 md:mt-0 bg-white text-orange-600 px-6 py-3 rounded-xl font-bold hover:bg-orange-50 transition flex items-center">
            <i class="fas fa-plus-circle mr-2"></i>Order Meal
        </a>
    </div>
</div>

<!-- KPI Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-orange-500">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm">Mess Balance</p>
                <p class="text-3xl font-bold text-gray-800">₹{{ number_format($student->mess_balance, 2) }}</p>
            </div>
            <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-wallet text-orange-500 text-xl"></i>
            </div>
        </div>
        <a href="{{ route('profile') }}" class="text-xs text-orange-500 mt-2 block hover:underline">Top up balance →</a>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm">Today's Orders</p>
                <p class="text-3xl font-bold text-gray-800">{{ $todayOrders->count() }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-shopping-bag text-blue-500 text-xl"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm">Total Orders</p>
                <p class="text-3xl font-bold text-gray-800">{{ $totalOrders }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-history text-green-500 text-xl"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-purple-500">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm">Room Info</p>
                <p class="text-lg font-bold text-gray-800">Block {{ $student->hostel_block }}</p>
                <p class="text-sm text-gray-500">Floor {{ $student->floor_number }}, Room {{ $student->room_number }}</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-building text-purple-500 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Today's Menu Preview -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-gray-800"><i class="fas fa-book-open mr-2 text-orange-500"></i>Today's Menu</h2>
            <a href="{{ route('menu.today') }}" class="text-orange-500 text-sm hover:underline">Full Menu →</a>
        </div>
        @forelse($todayMenu as $menu)
        <div class="flex items-start space-x-3 py-3 border-b last:border-0">
            <span class="text-xl">{{ $menu->meal_type === 'breakfast' ? '🌅' : ($menu->meal_type === 'lunch' ? '☀️' : ($menu->meal_type === 'snacks' ? '🍪' : '🌙')) }}</span>
            <div class="flex-1">
                <div class="flex justify-between items-center">
                    <p class="font-semibold text-gray-800 capitalize">{{ $menu->meal_type }}</p>
                    <span class="text-green-600 font-bold">₹{{ number_format($menu->price, 0) }}</span>
                </div>
                <p class="text-sm text-gray-500">{{ implode(', ', array_slice($menu->items, 0, 3)) }}{{ count($menu->items) > 3 ? '...' : '' }}</p>
            </div>
        </div>
        @empty
        <p class="text-gray-400 text-center py-8">No menu available for today yet.</p>
        @endforelse
    </div>

    <!-- Recent Orders -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-gray-800"><i class="fas fa-receipt mr-2 text-orange-500"></i>Recent Orders</h2>
            <a href="{{ route('order.index') }}" class="text-orange-500 text-sm hover:underline">All Orders →</a>
        </div>
        @forelse($recentOrders as $order)
        <div class="flex items-center justify-between py-3 border-b last:border-0">
            <div>
                <p class="font-semibold text-gray-800 text-sm">{{ $order->order_number }}</p>
                <p class="text-xs text-gray-500 capitalize">{{ $order->meal_type }} · {{ $order->created_at->diffForHumans() }}</p>
            </div>
            <div class="flex items-center space-x-3">
                <span class="text-sm font-bold text-gray-700">₹{{ number_format($order->total_amount, 0) }}</span>
                <span class="px-2 py-1 rounded-full text-xs font-medium bg-{{ $order->status_color }}-100 text-{{ $order->status_color }}-700">
                    {{ $order->status_label }}
                </span>
            </div>
        </div>
        @empty
        <div class="text-center py-8">
            <i class="fas fa-shopping-bag text-4xl text-gray-200 mb-3"></i>
            <p class="text-gray-400">No orders yet</p>
            <a href="{{ route('order.create') }}" class="text-orange-500 text-sm hover:underline">Place your first order →</a>
        </div>
        @endforelse
    </div>
</div>
@endsection
