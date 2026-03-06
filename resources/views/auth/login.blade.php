@extends('layouts.app')
@section('title', 'Login - MessMate')
@section('content')
<div class="max-w-md mx-auto">
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-orange-500 to-red-600 p-8 text-white text-center">
            <i class="fas fa-sign-in-alt text-4xl mb-3"></i>
            <h1 class="text-3xl font-bold">Student Login</h1>
            <p class="text-orange-100 mt-2">Sign in with Student ID, Email, or Phone</p>
        </div>
        <form action="{{ route('login') }}" method="POST" class="p-8 space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Student ID / Email / Phone *</label>
                <div class="relative">
                    <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" name="identifier" value="{{ old('identifier') }}" placeholder="STU001 or email or phone" class="w-full border-2 border-gray-200 rounded-lg pl-11 pr-4 py-3 focus:border-orange-400 focus:outline-none @error('identifier') border-red-400 @enderror">
                </div>
                @error('identifier')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Password *</label>
                <div class="relative">
                    <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="password" name="password" placeholder="Your password" class="w-full border-2 border-gray-200 rounded-lg pl-11 pr-4 py-3 focus:border-orange-400 focus:outline-none">
                </div>
            </div>
            <button type="submit" class="w-full bg-gradient-to-r from-orange-500 to-red-600 text-white py-4 rounded-xl font-bold text-lg hover:from-orange-600 hover:to-red-700 transition">
                <i class="fas fa-sign-in-alt mr-2"></i>Login
            </button>
        </form>
        <!-- Demo Credentials -->
        <div class="px-8 pb-6">
            <div class="bg-orange-50 rounded-xl p-4 border border-orange-200">
                <p class="text-sm font-bold text-orange-700 mb-2"><i class="fas fa-info-circle mr-1"></i>Demo Student Accounts</p>
                <div class="text-xs text-gray-600 space-y-1">
                    <p>Student ID: <strong>STU001</strong> | Password: <strong>student123</strong></p>
                    <p>Email: <strong>arjun@student.edu</strong> | Password: <strong>student123</strong></p>
                    <p>Phone: <strong>9876543210</strong> | Password: <strong>student123</strong></p>
                </div>
            </div>
            <p class="text-center text-gray-500 text-sm mt-4">Don't have an account? <a href="{{ route('register') }}" class="text-orange-500 font-semibold hover:underline">Register here</a></p>
            <p class="text-center mt-2"><a href="{{ route('admin.login') }}" class="text-gray-400 text-xs hover:text-gray-600"><i class="fas fa-user-shield mr-1"></i>Admin Login</a></p>
        </div>
    </div>
</div>
@endsection
