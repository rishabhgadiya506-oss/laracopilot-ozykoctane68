<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MessMate - Smart Hostel Mess Management')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .meal-card { transition: all 0.3s ease; }
        .meal-card:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(0,0,0,0.15); }
        .slot-btn { transition: all 0.2s ease; }
        .slot-btn:hover:not(:disabled) { transform: scale(1.02); }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navbar -->
    <nav class="bg-gradient-to-r from-orange-500 to-red-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
            <a href="/" class="flex items-center space-x-2">
                <i class="fas fa-utensils text-2xl"></i>
                <span class="text-xl font-bold">MessMate</span>
            </a>
            <div class="hidden md:flex items-center space-x-6">
                @if(session('student_logged_in'))
                    <a href="{{ route('dashboard') }}" class="hover:text-orange-200 transition"><i class="fas fa-home mr-1"></i>Dashboard</a>
                    <a href="{{ route('menu') }}" class="hover:text-orange-200 transition"><i class="fas fa-book-open mr-1"></i>Menu</a>
                    <a href="{{ route('order.create') }}" class="hover:text-orange-200 transition"><i class="fas fa-plus-circle mr-1"></i>Order</a>
                    <a href="{{ route('order.index') }}" class="hover:text-orange-200 transition"><i class="fas fa-list mr-1"></i>My Orders</a>
                    <div class="flex items-center space-x-3">
                        <span class="text-sm text-orange-200">{{ session('student_name') }}</span>
                        <a href="{{ route('profile') }}" class="bg-orange-600 px-3 py-1 rounded-full text-sm hover:bg-orange-700"><i class="fas fa-user"></i></a>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button class="bg-red-700 px-3 py-1 rounded-full text-sm hover:bg-red-800"><i class="fas fa-sign-out-alt"></i></button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('menu') }}" class="hover:text-orange-200">Menu</a>
                    <a href="{{ route('login') }}" class="bg-white text-orange-600 px-4 py-2 rounded-full font-semibold hover:bg-orange-50">Login</a>
                    <a href="{{ route('register') }}" class="border border-white px-4 py-2 rounded-full hover:bg-orange-600">Register</a>
                @endif
            </div>
            <!-- Mobile menu button -->
            <button onclick="document.getElementById('mobileMenu').classList.toggle('hidden')" class="md:hidden">
                <i class="fas fa-bars text-xl"></i>
            </button>
        </div>
        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden bg-orange-600 px-4 py-3 space-y-2">
            @if(session('student_logged_in'))
                <a href="{{ route('dashboard') }}" class="block hover:text-orange-200">Dashboard</a>
                <a href="{{ route('menu') }}" class="block hover:text-orange-200">Menu</a>
                <a href="{{ route('order.create') }}" class="block hover:text-orange-200">Place Order</a>
                <a href="{{ route('order.index') }}" class="block hover:text-orange-200">My Orders</a>
                <a href="{{ route('profile') }}" class="block hover:text-orange-200">Profile</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="block text-left w-full hover:text-orange-200">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block hover:text-orange-200">Login</a>
                <a href="{{ route('register') }}" class="block hover:text-orange-200">Register</a>
            @endif
        </div>
    </nav>

    <!-- Flash Messages -->
    <div class="max-w-7xl mx-auto px-4 pt-4">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4 flex justify-between items-center">
                <span><i class="fas fa-check-circle mr-2"></i>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
            </div>
        @endif
        @if(session('info'))
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded-lg mb-4">
                <i class="fas fa-info-circle mr-2"></i>{{ session('info') }}
            </div>
        @endif
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <main class="max-w-7xl mx-auto px-4 py-6">
        @yield('content')
    </main>

    <footer class="bg-gray-800 text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 py-12 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div>
                <div class="flex items-center space-x-2 mb-4">
                    <i class="fas fa-utensils text-orange-400 text-xl"></i>
                    <span class="text-xl font-bold">MessMate</span>
                </div>
                <p class="text-gray-400 text-sm">Smart hostel mess management system for modern campuses.</p>
            </div>
            <div>
                <h4 class="font-semibold mb-3 text-orange-400">Quick Links</h4>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li><a href="{{ route('menu') }}" class="hover:text-white">Daily Menu</a></li>
                    <li><a href="{{ route('order.create') }}" class="hover:text-white">Order Meal</a></li>
                    <li><a href="{{ route('order.index') }}" class="hover:text-white">My Orders</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold mb-3 text-orange-400">Meal Times</h4>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li><i class="fas fa-sun mr-2"></i>Breakfast: 7:00 - 9:00 AM</li>
                    <li><i class="fas fa-cloud-sun mr-2"></i>Lunch: 12:00 - 2:00 PM</li>
                    <li><i class="fas fa-cookie mr-2"></i>Snacks: 4:00 - 6:00 PM</li>
                    <li><i class="fas fa-moon mr-2"></i>Dinner: 7:00 - 9:00 PM</li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold mb-3 text-orange-400">Support</h4>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li><i class="fas fa-phone mr-2"></i>+91 98765 43210</li>
                    <li><i class="fas fa-envelope mr-2"></i>mess@campus.edu</li>
                    <li><i class="fas fa-clock mr-2"></i>7:00 AM - 10:00 PM</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-gray-700 py-6 text-center text-sm text-gray-400">
            <p>© {{ date('Y') }} MessMate. All rights reserved.</p>
            <p class="mt-2">Made with ❤️ by <a href="https://laracopilot.com/" target="_blank" class="text-orange-400 hover:underline">LaraCopilot</a></p>
        </div>
    </footer>
</body>
</html>
