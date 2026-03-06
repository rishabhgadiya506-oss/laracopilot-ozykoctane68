@extends('layouts.admin')
@section('page-title', 'Order Details')
@section('content')
<div class="max-w-3xl">
    <div class="flex items-center space-x-4 mb-6">
        <a href="{{ route('admin.orders.index') }}" class="text-gray-500 hover:text-gray-700"><i class="fas fa-arrow-left"></i></a>
        <h2 class="text-xl font-bold text-gray-800">{{ $order->order_number }}</h2>
        <span class="px-3 py-1 rounded-full text-sm font-medium bg-{{ $order->status_color }}-100 text-{{ $order->status_color }}-700">{{ $order->status_label }}</span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <!-- Order Info -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-bold mb-4">Order Information</h3>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between"><span class="text-gray-500">Order #</span><span class="font-mono">{{ $order->order_number }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Token</span><span class="font-bold font-mono text-orange-600">{{ $order->token_code }}</span></div>
                <div class="flex justify-between capitalize"><span class="text-gray-500">Meal Type</span><span>{{ $order->meal_type }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Time Slot</span><span>{{ $order->timeSlot ? $order->timeSlot->display_time : 'N/A' }}</span></div>
                <div class="flex justify-between capitalize"><span class="text-gray-500">Pickup</span><span>{{ str_replace('_', ' ', $order->pickup_location) }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Total</span><span class="font-bold text-green-600">₹{{ number_format($order->total_amount, 2) }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Ordered At</span><span>{{ $order->created_at->format('d M Y, h:i A') }}</span></div>
            </div>
        </div>
        <!-- Student Info -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-bold mb-4">Student Information</h3>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between"><span class="text-gray-500">Name</span><span>{{ $order->student->name ?? 'N/A' }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Student ID</span><span class="font-mono">{{ $order->student->student_id ?? 'N/A' }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Email</span><span>{{ $order->student->email ?? 'N/A' }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Room</span><span>{{ $order->student ? $order->student->full_room : 'N/A' }}</span></div>
            </div>
            <!-- Update Status -->
            <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="mt-5">
                @csrf @method('PUT')
                <label class="block text-sm font-semibold mb-2">Update Status</label>
                <div class="flex space-x-2">
                    <select name="status" class="flex-1 border-2 border-gray-200 rounded-lg px-3 py-2 focus:border-orange-400 focus:outline-none text-sm">
                        @foreach(['pending', 'confirmed', 'ready', 'collected', 'cancelled'] as $status)
                            <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="bg-orange-500 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-orange-600 transition">Update</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Items & Payment -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="font-bold mb-4">Order Items & Payment</h3>
        @foreach($order->items as $item)
        <div class="flex justify-between py-2 border-b last:border-0 text-sm">
            <span>{{ $item->item_name }}</span>
            <span class="font-bold">₹{{ number_format($item->price, 2) }}</span>
        </div>
        @endforeach
        @if($order->payment)
        <div class="mt-4 bg-green-50 rounded-lg p-4 text-sm">
            <p class="font-bold mb-2">Payment Details</p>
            <div class="grid grid-cols-2 gap-2">
                <div><span class="text-gray-500">Method:</span> {{ $order->payment->method_label }}</div>
                <div><span class="text-gray-500">Status:</span> <span class="text-green-600 capitalize">{{ $order->payment->payment_status }}</span></div>
                <div class="col-span-2"><span class="text-gray-500">TXN:</span> <span class="font-mono text-xs">{{ $order->payment->transaction_id }}</span></div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
