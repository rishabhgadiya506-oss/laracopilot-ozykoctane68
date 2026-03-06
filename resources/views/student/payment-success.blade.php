@extends('layouts.app')
@section('title', 'Payment Successful - MessMate')
@section('content')
<div class="max-w-lg mx-auto text-center">
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-green-400 to-green-600 p-10 text-white">
            <div class="w-20 h-20 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-check text-4xl"></i>
            </div>
            <h1 class="text-3xl font-bold">Payment Successful!</h1>
            <p class="text-green-100 mt-2">Your meal order is confirmed</p>
        </div>
        <div class="p-8">
            <div class="bg-gray-50 rounded-xl p-4 mb-6 text-left space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Order Number</span>
                    <span class="font-bold">{{ $order->order_number }}</span>
                </div>
                <div class="flex justify-between text-sm capitalize">
                    <span class="text-gray-500">Meal</span>
                    <span class="font-semibold">{{ $order->meal_type }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Pickup Slot</span>
                    <span class="font-semibold">{{ $order->timeSlot ? $order->timeSlot->display_time : 'N/A' }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Amount Paid</span>
                    <span class="font-bold text-green-600">₹{{ number_format($order->total_amount, 2) }}</span>
                </div>
                @if($order->payment)
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Payment Method</span>
                    <span class="font-semibold">{{ $order->payment->method_label }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Transaction ID</span>
                    <span class="font-mono text-xs">{{ $order->payment->transaction_id }}</span>
                </div>
                @endif
            </div>

            <a href="{{ route('token.show', $order->id) }}" class="block w-full bg-gradient-to-r from-orange-500 to-red-600 text-white py-4 rounded-xl font-bold text-lg hover:from-orange-600 hover:to-red-700 transition mb-3">
                <i class="fas fa-qrcode mr-2"></i>View Digital Token / QR Code
            </a>
            <a href="{{ route('order.index') }}" class="block w-full bg-gray-100 text-gray-700 py-3 rounded-xl font-semibold hover:bg-gray-200 transition">
                <i class="fas fa-list mr-2"></i>My Orders
            </a>
        </div>
    </div>
</div>
@endsection
