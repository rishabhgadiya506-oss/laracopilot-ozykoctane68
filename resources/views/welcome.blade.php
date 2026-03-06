<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MessMate - Smart Hostel Mess Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Hero -->
    <section class="bg-gradient-to-br from-orange-500 via-red-500 to-red-600 text-white">
        <nav class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <i class="fas fa-utensils text-2xl"></i>
                <span class="text-2xl font-bold">MessMate</span>
            </div>
            <div class="space-x-4">
                <a href="{{ route('login') }}" class="bg-white text-orange-600 px-5 py-2 rounded-full font-semibold hover:bg-orange-50 transition">Login</a>
                <a href="{{ route('register') }}" class="border border-white px-5 py-2 rounded-full hover:bg-orange-600 transition">Register</a>
            </div>
        </nav>
        <div class="max-w-7xl mx-auto px-4 py-24 text-center">
            <div class="inline-block bg-orange-600 bg-opacity-40 px-4 py-1 rounded-full text-sm mb-6">🍽️ Smart Campus Dining</div>
            <h1 class="text-5xl md:text-6xl font-bold mb-6 leading-tight">Your Campus Mess,<br><span class="text-yellow-300">Smartly Managed</span></h1>
            <p class="text-xl text-orange-100 max-w-2xl mx-auto mb-10">Order meals, choose time slots, pay digitally, and collect with a QR code token. No queues, no waiting.</p>
            <div class="flex flex-col md:flex-row gap-4 justify-center">
                <a href="{{ route('register') }}" class="bg-white text-orange-600 px-8 py-4 rounded-xl text-lg font-bold hover:bg-orange-50 transition shadow-lg"><i class="fas fa-user-plus mr-2"></i>Get Started Free</a>
                <a href="{{ route('menu') }}" class="border-2 border-white px-8 py-4 rounded-xl text-lg font-semibold hover:bg-orange-600 transition"><i class="fas fa-book-open mr-2"></i>View Today's Menu</a>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="max-w-7xl mx-auto px-4 py-20">
        <div class="text-center mb-14">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Everything You Need for Hassle-Free Dining</h2>
            <p class="text-gray-500 text-lg">Modern mess management built for students and administrators</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-lg transition text-center">
                <div class="w-16 h-16 bg-orange-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-qrcode text-2xl text-orange-500"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Digital Meal Tokens</h3>
                <p class="text-gray-500">Get a unique QR code token after ordering. Show it at the counter — no paper slips needed.</p>
            </div>
            <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-lg transition text-center">
                <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-clock text-2xl text-green-500"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Time Slot Booking</h3>
                <p class="text-gray-500">Choose your pickup time slot to avoid crowding. Each slot has limited capacity for a smooth experience.</p>
            </div>
            <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-lg transition text-center">
                <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-credit-card text-2xl text-blue-500"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Digital Payments</h3>
                <p class="text-gray-500">Pay via UPI, card, or prepaid mess balance. Fast, cashless, and tracked automatically.</p>
            </div>
            <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-lg transition text-center">
                <div class="w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-id-card text-2xl text-purple-500"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Multi-Login Options</h3>
                <p class="text-gray-500">Login with your Student ID, email address, or phone number — whichever you remember.</p>
            </div>
            <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-lg transition text-center">
                <div class="w-16 h-16 bg-yellow-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-map-marker-alt text-2xl text-yellow-500"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Flexible Pickup</h3>
                <p class="text-gray-500">Collect from mess hall, hostel floor, or classroom. Choose what's most convenient for you.</p>
            </div>
            <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-lg transition text-center">
                <div class="w-16 h-16 bg-red-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-calendar-alt text-2xl text-red-500"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Weekly Menu Planning</h3>
                <p class="text-gray-500">View the full week's menu in advance. Breakfast, lunch, snacks, and dinner — always updated.</p>
            </div>
        </div>
    </section>

    <!-- Meals -->
    <section class="bg-gradient-to-r from-orange-50 to-red-50 py-16">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-12 text-gray-800">Four Delicious Meals Every Day</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="bg-white rounded-xl p-6 shadow-sm">
                    <div class="text-4xl mb-3">🌅</div>
                    <h3 class="font-bold text-gray-800">Breakfast</h3>
                    <p class="text-sm text-gray-500 mt-1">7:00 – 9:00 AM</p>
                    <p class="text-xs text-gray-400 mt-2">Idli, Dosa, Paratha & more</p>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-sm">
                    <div class="text-4xl mb-3">☀️</div>
                    <h3 class="font-bold text-gray-800">Lunch</h3>
                    <p class="text-sm text-gray-500 mt-1">12:00 – 2:00 PM</p>
                    <p class="text-xs text-gray-400 mt-2">Rice, Dal, Roti & Sabzi</p>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-sm">
                    <div class="text-4xl mb-3">🍪</div>
                    <h3 class="font-bold text-gray-800">Snacks</h3>
                    <p class="text-sm text-gray-500 mt-1">4:00 – 6:00 PM</p>
                    <p class="text-xs text-gray-400 mt-2">Samosa, Chai & Pakora</p>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-sm">
                    <div class="text-4xl mb-3">🌙</div>
                    <h3 class="font-bold text-gray-800">Dinner</h3>
                    <p class="text-sm text-gray-500 mt-1">7:00 – 9:00 PM</p>
                    <p class="text-xs text-gray-400 mt-2">Biryani, Paneer & Kheer</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="bg-gray-900 text-white py-20 text-center">
        <h2 class="text-4xl font-bold mb-4">Ready to Order Smarter?</h2>
        <p class="text-gray-400 text-lg mb-8">Join thousands of students already using MessMate on campus.</p>
        <a href="{{ route('register') }}" class="bg-orange-500 text-white px-10 py-4 rounded-xl text-lg font-bold hover:bg-orange-600 transition">Create Your Account</a>
    </section>

    <footer class="bg-gray-800 text-white">
        <div class="max-w-7xl mx-auto px-4 py-12 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div>
                <div class="flex items-center space-x-2 mb-4"><i class="fas fa-utensils text-orange-400 text-xl"></i><span class="text-xl font-bold">MessMate</span></div>
                <p class="text-gray-400 text-sm">Smart hostel mess management for modern campuses.</p>
            </div>
            <div><h4 class="font-semibold mb-3 text-orange-400">Students</h4><ul class="space-y-2 text-gray-400 text-sm"><li><a href="{{ route('register') }}" class="hover:text-white">Register</a></li><li><a href="{{ route('login') }}" class="hover:text-white">Login</a></li><li><a href="{{ route('menu') }}" class="hover:text-white">View Menu</a></li></ul></div>
            <div><h4 class="font-semibold mb-3 text-orange-400">Admin</h4><ul class="space-y-2 text-gray-400 text-sm"><li><a href="{{ route('admin.login') }}" class="hover:text-white">Admin Login</a></li></ul></div>
            <div><h4 class="font-semibold mb-3 text-orange-400">Contact</h4><ul class="space-y-2 text-gray-400 text-sm"><li>mess@campus.edu</li><li>+91 98765 43210</li></ul></div>
        </div>
        <div class="border-t border-gray-700 py-6 text-center text-sm text-gray-400">
            <p>© {{ date('Y') }} MessMate. All rights reserved.</p>
            <p class="mt-2">Made with ❤️ by <a href="https://laracopilot.com/" target="_blank" class="text-orange-400 hover:underline">LaraCopilot</a></p>
        </div>
    </footer>
</body>
</html>
