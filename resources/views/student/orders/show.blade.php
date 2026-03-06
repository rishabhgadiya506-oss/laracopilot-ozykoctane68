@extends('layouts.app')
@section('title', 'Order Details - MessMate')
@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6 flex items-center space-x-4">
        <a href="{{ route('order.index') }}" class="text-gray-500 hover:text-gray-700"><i class="fas fa-arrow-left"></i></a>
        <h1 class="text-2xl font-bold text-gray-800">Order {{ $order->order_number }}</h1>
        <span class="px-3 py-1 rounded-full text-sm font-medium bg-{{ $order->status_color }}-100 text-{{ $order->status_color }}-700">{{ $order->status_label }}</span>
    </div>

    <div class="bg-white rounded-2xl shadow-sm overflow-hidden mb-6">
        <div class="bg-gradient-to-r from-orange-500 to-red-600 p-6 text-white">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-orange-200 text-sm">Order Total</p>
                    <p class="text-4xl font-bold">₹{{ number_format($order->total_amount, 2) }}</p>
                </div>
                <div class="text-right">
                    <p class="text-orange-200 text-sm capitalize">{{ $order->meal_type }}</p>
                    <p class="text-lg font-semibold">{{ $order->created_at->format('d M Y') }}</p>
                </div>
            </div>
        </div>
        <div class="p-6 space-y-4">
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div><p class="text-gray-500">Time Slot</p><p class="font-semibold">{{ $order->timeSlot ? $order->timeSlot->display_time : 'N/A' }}</p></div>
                <div><p class="text-gray-500">Pickup Location</p><p class="font-semibold">{{ ucwords(str_replace('_', ' ', $order->pickup_location)) }}</p></div>
                @if($order->pickup_details)<div class="col-span-2"><p class="text-gray-500">Pickup Details</p><p class="font-semibold">{{ $order->pickup_details }}</p></div>@endif
                @if($order->special_instructions)<div class="col-span-2"><p class="text-gray-500">Special Instructions</p><p class="font-semibold">{{ $order->special_instructions }}</p></div>@endif
            </div>
            <div class="border-t pt-4">
                <h3 class="font-bold mb-3">Order Items</h3>
                @foreach($order->items as $item)
                <div class="flex justify-between text-sm py-2 border-b last:border-0">
                    <span>{{ $item->item_name }}</span>
                    <span class="font-semibold">₹{{ number_format($item->price, 2) }}</span>
                </div>
                @endforeach
            </div>
            @if($order->payment)
            <div class="border-t pt-4">
                <h3 class="font-bold mb-3">Payment Info</h3>
                <div class="grid grid-cols-2 gap-2 text-sm">
                    <div><p class="text-gray-500">Method</p><p class="font-semibold">{{ $order->payment->method_label }}</p></div>
                    <div><p class="text-gray-500">Status</p><p class="font-semibold text-green-600 capitalize">{{ $order->payment->payment_status }}</p></div>
                    <div class="col-span-2"><p class="text-gray-500">Transaction ID</p><p class="font-semibold font-mono text-xs">{{ $order->payment->transaction_id }}</p></div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <div class="flex space-x-3">
        @if(in_array($order->status, ['confirmed', 'ready']))
        <a href="{{ route('token.show', $order->id) }}" class="flex-1 bg-gradient-to-r from-orange-500 to-red-600 text-white py-3 rounded-xl font-bold text-center hover:from-orange-600 hover:to-red-700 transition">
            <i class="fas fa-qrcode mr-2"></i>View Digital Token
        </a>
        @endif
        @if($order->status === 'pending')
        <a href="{{ route('payment.show', $order->id) }}" class="flex-1 bg-green-500 text-white py-3 rounded-xl font-bold text-center hover:bg-green-600 transition">
            <i class="fas fa-credit-card mr-2"></i>Complete Payment
        </a>
        <a href="{{ route('order.cancel', $order->id) }}" class="bg-red-100 text-red-600 px-4 py-3 rounded-xl font-semibold hover:bg-red-200 transition" onclick="return confirm('Cancel this order?')">
            Cancel
        </a>
        @endif
    </div>
</div>
@endsection
