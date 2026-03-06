@extends('layouts.app')
@section('title', 'Payment - MessMate')
@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-6"><i class="fas fa-credit-card mr-3 text-orange-500"></i>Complete Payment</h1>

    <!-- Order Summary -->
    <div class="bg-white rounded-2xl shadow-sm p-6 mb-6">
        <h2 class="font-bold text-gray-800 mb-4">Order Summary</h2>
        <div class="flex justify-between items-center py-2 border-b">
            <span class="text-gray-600">Order</span>
            <span class="font-semibold">{{ $order->order_number }}</span>
        </div>
        <div class="flex justify-between items-center py-2 border-b capitalize">
            <span class="text-gray-600">Meal</span>
            <span class="font-semibold">{{ $order->meal_type }}</span>
        </div>
        <div class="flex justify-between items-center py-2 border-b">
            <span class="text-gray-600">Time Slot</span>
            <span class="font-semibold">{{ $order->timeSlot ? $order->timeSlot->display_time : 'N/A' }}</span>
        </div>
        <div class="flex justify-between items-center py-3 font-bold text-lg">
            <span>Total Amount</span>
            <span class="text-green-600">₹{{ number_format($order->total_amount, 2) }}</span>
        </div>
    </div>

    <!-- Payment Form -->
    <form action="{{ route('payment.process', $order->id) }}" method="POST" class="bg-white rounded-2xl shadow-sm p-6">
        @csrf
        <h2 class="font-bold text-gray-800 mb-5">Select Payment Method</h2>

        <!-- Mess Balance -->
        <label class="block cursor-pointer mb-3">
            <div class="flex items-center p-4 border-2 border-gray-200 rounded-xl hover:border-orange-300 transition" id="balanceOption">
                <input type="radio" name="payment_method" value="mess_balance" class="mr-3" onchange="showPaymentForm('balance')">
                <div class="flex-1">
                    <p class="font-semibold"><i class="fas fa-wallet mr-2 text-purple-500"></i>Mess Balance</p>
                    <p class="text-sm text-gray-500">Available: <span class="font-bold text-green-600">₹{{ number_format($student->mess_balance, 2) }}</span></p>
                </div>
                @if($student->mess_balance >= $order->total_amount)
                    <span class="text-xs text-green-600 bg-green-100 px-2 py-1 rounded-full">Sufficient</span>
                @else
                    <span class="text-xs text-red-600 bg-red-100 px-2 py-1 rounded-full">Insufficient</span>
                @endif
            </div>
        </label>

        <!-- UPI -->
        <label class="block cursor-pointer mb-3">
            <div class="flex items-center p-4 border-2 border-gray-200 rounded-xl hover:border-orange-300 transition">
                <input type="radio" name="payment_method" value="upi" class="mr-3" onchange="showPaymentForm('upi')">
                <div>
                    <p class="font-semibold"><i class="fas fa-mobile-alt mr-2 text-blue-500"></i>UPI Payment</p>
                    <p class="text-sm text-gray-500">GPay, PhonePe, Paytm, BHIM</p>
                </div>
            </div>
        </label>

        <!-- Card -->
        <label class="block cursor-pointer mb-5">
            <div class="flex items-center p-4 border-2 border-gray-200 rounded-xl hover:border-orange-300 transition">
                <input type="radio" name="payment_method" value="card" class="mr-3" onchange="showPaymentForm('card')">
                <div>
                    <p class="font-semibold"><i class="fas fa-credit-card mr-2 text-green-500"></i>Debit / Credit Card</p>
                    <p class="text-sm text-gray-500">Visa, Mastercard, RuPay</p>
                </div>
            </div>
        </label>

        <!-- UPI Form -->
        <div id="upiForm" style="display:none" class="bg-blue-50 rounded-xl p-4 mb-5">
            <label class="block text-sm font-semibold text-gray-700 mb-2">UPI ID</label>
            <input type="text" name="upi_id" placeholder="yourname@upi" class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:border-orange-400 focus:outline-none">
            @error('upi_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <!-- Card Form -->
        <div id="cardForm" style="display:none" class="bg-green-50 rounded-xl p-4 mb-5 space-y-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Card Number</label>
                <input type="text" name="card_number" placeholder="1234 5678 9012 3456" maxlength="19" class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:border-orange-400 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Cardholder Name</label>
                <input type="text" name="card_name" placeholder="Name on card" class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:border-orange-400 focus:outline-none">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Expiry Date</label>
                    <input type="text" name="card_expiry" placeholder="MM/YY" maxlength="5" class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:border-orange-400 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">CVV</label>
                    <input type="password" name="card_cvv" placeholder="***" maxlength="3" class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:border-orange-400 focus:outline-none">
                </div>
            </div>
        </div>

        @error('payment_method')<p class="text-red-500 text-sm mb-3">{{ $message }}</p>@enderror

        <button type="submit" class="w-full bg-gradient-to-r from-green-500 to-green-600 text-white py-4 rounded-xl font-bold text-lg hover:from-green-600 hover:to-green-700 transition shadow-lg">
            <i class="fas fa-lock mr-2"></i>Pay ₹{{ number_format($order->total_amount, 2) }} Securely
        </button>
    </form>
</div>

<script>
function showPaymentForm(type) {
    document.getElementById('upiForm').style.display = type === 'upi' ? 'block' : 'none';
    document.getElementById('cardForm').style.display = type === 'card' ? 'block' : 'none';
}
</script>
@endsection
