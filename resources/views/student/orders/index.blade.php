@extends('layouts.app')
@section('title', 'My Orders - MessMate')
@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold text-gray-800"><i class="fas fa-receipt mr-3 text-orange-500"></i>My Orders</h1>
        <p class="text-gray-500 mt-1">Track all your meal orders</p>
    </div>
    <a href="{{ route('order.create') }}" class="bg-gradient-to-r from-orange-500 to-red-600 text-white px-5 py-2.5 rounded-xl font-semibold hover:from-orange-600 hover:to-red-700 transition">
        <i class="fas fa-plus-circle mr-2"></i>New Order
    </a>
</div>

@forelse($orders as $order)
<div class="bg-white rounded-xl shadow-sm p-5 mb-4 flex flex-col md:flex-row justify-between items-start md:items-center">
    <div class="flex-1">
        <div class="flex items-center space-x-3 mb-2">
            <span class="font-bold text-gray-800">{{ $order->order_number }}</span>
            <span class="px-2 py-1 rounded-full text-xs font-medium bg-{{ $order->status_color }}-100 text-{{ $order->status_color }}-700">
                {{ $order->status_label }}
            </span>
            <span class="text-xs text-gray-400 capitalize">{{ $order->meal_type }}</span>
        </div>
        <p class="text-sm text-gray-600"><i class="fas fa-clock mr-1 text-gray-400"></i>Slot: {{ $order->timeSlot ? $order->timeSlot->display_time : 'N/A' }}</p>
        <p class="text-sm text-gray-600"><i class="fas fa-map-marker-alt mr-1 text-gray-400"></i>{{ ucwords(str_replace('_', ' ', $order->pickup_location)) }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ $order->created_at->format('d M Y, h:i A') }}</p>
    </div>
    <div class="mt-4 md:mt-0 flex items-center space-x-3">
        <span class="text-xl font-bold text-gray-800">₹{{ number_format($order->total_amount, 2) }}</span>
        <a href="{{ route('order.show', $order->id) }}" class="bg-gray-100 text-gray-700 px-3 py-2 rounded-lg text-sm hover:bg-gray-200 transition">
            <i class="fas fa-eye mr-1"></i>View
        </a>
        @if(in_array($order->status, ['confirmed', 'ready']))
        <a href="{{ route('token.show', $order->id) }}" class="bg-orange-100 text-orange-700 px-3 py-2 rounded-lg text-sm hover:bg-orange-200 transition">
            <i class="fas fa-qrcode mr-1"></i>Token
        </a>
        @endif
        @if($order->status === 'pending')
        <a href="{{ route('payment.show', $order->id) }}" class="bg-green-100 text-green-700 px-3 py-2 rounded-lg text-sm hover:bg-green-200 transition">
            <i class="fas fa-credit-card mr-1"></i>Pay
        </a>
        @endif
    </div>
</div>
@empty
<div class="bg-white rounded-2xl p-16 text-center">
    <i class="fas fa-shopping-bag text-6xl text-gray-200 mb-4"></i>
    <h3 class="text-xl font-semibold text-gray-600">No orders yet</h3>
    <p class="text-gray-400 mt-2 mb-6">Start by placing your first meal order</p>
    <a href="{{ route('order.create') }}" class="bg-orange-500 text-white px-6 py-3 rounded-xl font-semibold hover:bg-orange-600 transition">Order Now</a>
</div>
@endforelse
<div class="mt-4">{{ $orders->links() }}</div>
@endsection
