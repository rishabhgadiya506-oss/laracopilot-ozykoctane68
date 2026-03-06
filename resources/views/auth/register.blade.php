@extends('layouts.app')
@section('title', 'Register - MessMate')
@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-orange-500 to-red-600 p-8 text-white text-center">
            <i class="fas fa-user-plus text-4xl mb-3"></i>
            <h1 class="text-3xl font-bold">Student Registration</h1>
            <p class="text-orange-100 mt-2">Create your MessMate account</p>
        </div>
        <form action="{{ route('register') }}" method="POST" class="p-8 space-y-5">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Full Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Arjun Sharma" class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:border-orange-400 focus:outline-none @error('name') border-red-400 @enderror">
                    @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Student ID *</label>
                    <input type="text" name="student_id" value="{{ old('student_id') }}" placeholder="STU2024001" class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:border-orange-400 focus:outline-none @error('student_id') border-red-400 @enderror">
                    @error('student_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Email Address *</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="arjun@student.edu" class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:border-orange-400 focus:outline-none @error('email') border-red-400 @enderror">
                    @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Phone Number *</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="9876543210" class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:border-orange-400 focus:outline-none @error('phone') border-red-400 @enderror">
                    @error('phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="border-t pt-4">
                <h3 class="font-semibold text-gray-700 mb-3"><i class="fas fa-building mr-2 text-orange-500"></i>Hostel Details</h3>
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Hostel Block *</label>
                        <input type="text" name="hostel_block" value="{{ old('hostel_block') }}" placeholder="A" class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:border-orange-400 focus:outline-none @error('hostel_block') border-red-400 @enderror">
                        @error('hostel_block')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Floor Number *</label>
                        <input type="text" name="floor_number" value="{{ old('floor_number') }}" placeholder="2" class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:border-orange-400 focus:outline-none @error('floor_number') border-red-400 @enderror">
                        @error('floor_number')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Room Number *</label>
                        <input type="text" name="room_number" value="{{ old('room_number') }}" placeholder="204" class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:border-orange-400 focus:outline-none @error('room_number') border-red-400 @enderror">
                        @error('room_number')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Password *</label>
                    <input type="password" name="password" placeholder="Min 6 characters" class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:border-orange-400 focus:outline-none @error('password') border-red-400 @enderror">
                    @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Confirm Password *</label>
                    <input type="password" name="password_confirmation" placeholder="Repeat password" class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:border-orange-400 focus:outline-none">
                </div>
            </div>
            <button type="submit" class="w-full bg-gradient-to-r from-orange-500 to-red-600 text-white py-4 rounded-xl font-bold text-lg hover:from-orange-600 hover:to-red-700 transition">
                <i class="fas fa-user-plus mr-2"></i>Create Account
            </button>
            <p class="text-center text-gray-500">Already have an account? <a href="{{ route('login') }}" class="text-orange-500 font-semibold hover:underline">Login here</a></p>
        </form>
    </div>
</div>
@endsection
