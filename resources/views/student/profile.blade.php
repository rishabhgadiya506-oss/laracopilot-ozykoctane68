@extends('layouts.app')
@section('title', 'My Profile - MessMate')
@section('content')
<div class="max-w-3xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-6"><i class="fas fa-user-circle mr-3 text-orange-500"></i>My Profile</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Profile Card -->
        <div class="bg-white rounded-2xl shadow-sm p-6 text-center">
            <div class="w-20 h-20 bg-gradient-to-br from-orange-400 to-red-500 rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="text-3xl font-bold text-white">{{ substr($student->name, 0, 1) }}</span>
            </div>
            <h2 class="text-xl font-bold text-gray-800">{{ $student->name }}</h2>
            <p class="text-orange-500 font-mono">{{ $student->student_id }}</p>
            <p class="text-gray-500 text-sm mt-1">{{ $student->email }}</p>
            <div class="mt-4 bg-orange-50 rounded-xl p-4">
                <p class="text-sm text-gray-500">Mess Balance</p>
                <p class="text-3xl font-bold text-orange-600">₹{{ number_format($student->mess_balance, 2) }}</p>
            </div>
        </div>

        <!-- Update Form -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <h3 class="font-bold text-gray-800 mb-4"><i class="fas fa-edit mr-2 text-orange-400"></i>Update Profile</h3>
                <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Full Name</label>
                            <input type="text" name="name" value="{{ old('name', $student->name) }}" class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 focus:border-orange-400 focus:outline-none @error('name') border-red-400 @enderror">
                            @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Phone</label>
                            <input type="tel" name="phone" value="{{ old('phone', $student->phone) }}" class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 focus:border-orange-400 focus:outline-none @error('phone') border-red-400 @enderror">
                            @error('phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Hostel Block</label>
                            <input type="text" name="hostel_block" value="{{ old('hostel_block', $student->hostel_block) }}" class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 focus:border-orange-400 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Floor Number</label>
                            <input type="text" name="floor_number" value="{{ old('floor_number', $student->floor_number) }}" class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 focus:border-orange-400 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Room Number</label>
                            <input type="text" name="room_number" value="{{ old('room_number', $student->room_number) }}" class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 focus:border-orange-400 focus:outline-none">
                        </div>
                    </div>
                    <button type="submit" class="bg-orange-500 text-white px-6 py-2.5 rounded-xl font-semibold hover:bg-orange-600 transition">Update Profile</button>
                </form>
            </div>

            <!-- Change Password -->
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <h3 class="font-bold text-gray-800 mb-4"><i class="fas fa-lock mr-2 text-gray-400"></i>Change Password</h3>
                <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="name" value="{{ $student->name }}">
                    <input type="hidden" name="phone" value="{{ $student->phone }}">
                    <input type="hidden" name="hostel_block" value="{{ $student->hostel_block }}">
                    <input type="hidden" name="floor_number" value="{{ $student->floor_number }}">
                    <input type="hidden" name="room_number" value="{{ $student->room_number }}">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Current Password</label>
                        <input type="password" name="current_password" class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 focus:border-orange-400 focus:outline-none @error('current_password') border-red-400 @enderror">
                        @error('current_password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">New Password</label>
                            <input type="password" name="new_password" class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 focus:border-orange-400 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Confirm Password</label>
                            <input type="password" name="new_password_confirmation" class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 focus:border-orange-400 focus:outline-none">
                        </div>
                    </div>
                    <button type="submit" class="bg-gray-800 text-white px-6 py-2.5 rounded-xl font-semibold hover:bg-gray-900 transition">Change Password</button>
                </form>
            </div>

            <!-- Top Up Balance -->
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <h3 class="font-bold text-gray-800 mb-4"><i class="fas fa-plus-circle mr-2 text-green-500"></i>Top Up Mess Balance</h3>
                <form action="{{ route('balance.topup') }}" method="POST" class="flex gap-3">
                    @csrf
                    <input type="number" name="amount" placeholder="Amount (₹100 - ₹10000)" min="100" max="10000" class="flex-1 border-2 border-gray-200 rounded-lg px-4 py-2.5 focus:border-orange-400 focus:outline-none">
                    <select name="payment_method" class="border-2 border-gray-200 rounded-lg px-3 py-2.5 focus:border-orange-400 focus:outline-none">
                        <option value="upi">UPI</option>
                        <option value="card">Card</option>
                    </select>
                    <button type="submit" class="bg-green-500 text-white px-5 py-2.5 rounded-xl font-semibold hover:bg-green-600 transition">Add</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
