@extends('layouts.app')
@section('title', 'Meal Token - MessMate')
@section('content')
<div class="max-w-md mx-auto">
    <!-- Print button -->
    <div class="flex justify-between items-center mb-4 print:hidden">
        <a href="{{ route('order.show', $order->id) }}" class="text-gray-500 hover:text-gray-700"><i class="fas fa-arrow-left mr-2"></i>Back</a>
        <button onclick="window.print()" class="bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-gray-900 transition"><i class="fas fa-print mr-2"></i>Print / Save PDF</button>
    </div>

    <!-- Token Card -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden border-4 border-orange-500">
        <!-- Header -->
        <div class="bg-gradient-to-r from-orange-500 to-red-600 p-6 text-white text-center">
            <div class="flex items-center justify-center space-x-2 mb-2">
                <i class="fas fa-utensils text-xl"></i>
                <span class="text-xl font-bold">MessMate</span>
            </div>
            <p class="text-orange-200 text-sm">Digital Meal Token</p>
        </div>

        <!-- QR Code Section -->
        <div class="p-8 text-center">
            <!-- QR Code (using free QR API) -->
            <div class="inline-block border-4 border-gray-200 rounded-xl p-3 mb-4">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ urlencode($order->order_number . '|' . $order->token_code) }}" alt="QR Code" class="w-44 h-44" loading="lazy">
            </div>

            <!-- Token Code -->
            <div class="bg-orange-50 rounded-xl p-4 mb-5">
                <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">Token Code</p>
                <p class="text-4xl font-bold font-mono tracking-widest text-orange-600">{{ $order->token_code }}</p>
            </div>

            <!-- Order Details -->
            <div class="text-left space-y-3 bg-gray-50 rounded-xl p-4">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500"><i class="fas fa-hashtag mr-1"></i>Order</span>
                    <span class="font-bold">{{ $order->order_number }}</span>
                </div>
                <div class="flex justify-between text-sm capitalize">
                    <span class="text-gray-500"><i class="fas fa-utensils mr-1"></i>Meal</span>
                    <span class="font-semibold">{{ $order->meal_type }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500"><i class="fas fa-clock mr-1"></i>Time Slot</span>
                    <span class="font-semibold">{{ $order->timeSlot ? $order->timeSlot->display_time : 'N/A' }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500"><i class="fas fa-map-marker-alt mr-1"></i>Pickup</span>
                    <span class="font-semibold">{{ ucwords(str_replace('_', ' ', $order->pickup_location)) }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500"><i class="fas fa-user mr-1"></i>Student</span>
                    <span class="font-semibold">{{ $order->student->name }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500"><i class="fas fa-id-card mr-1"></i>Student ID</span>
                    <span class="font-semibold">{{ $order->student->student_id }}</span>
                </div>
            </div>

            <!-- Status -->
            <div class="mt-5">
                <span class="px-4 py-2 rounded-full text-sm font-bold bg-{{ $order->status_color }}-100 text-{{ $order->status_color }}-700">
                    {{ $order->status_label }}
                </span>
            </div>

            <p class="text-xs text-gray-400 mt-4">Show this token at the mess counter to collect your meal</p>
        </div>

        <!-- Footer -->
        <div class="bg-gray-100 px-6 py-3 text-center text-xs text-gray-500">
            Valid for {{ now()->format('d M Y') }} · MessMate Campus System
        </div>
    </div>
</div>
@endsection
