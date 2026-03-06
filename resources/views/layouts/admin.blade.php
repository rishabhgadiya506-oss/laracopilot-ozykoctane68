<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MessMate Admin Panel')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-gradient-to-b from-gray-900 to-gray-800 text-white flex-shrink-0">
            <div class="p-6 border-b border-gray-700">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-utensils text-orange-400 text-xl"></i>
                    <span class="text-xl font-bold">MessMate</span>
                </div>
                <p class="text-gray-400 text-xs mt-1">Admin Panel</p>
            </div>
            <div class="p-4 border-b border-gray-700">
                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 bg-orange-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-user-shield text-sm"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium">{{ session('admin_name', 'Admin') }}</p>
                        <p class="text-xs text-gray-400 capitalize">{{ session('admin_role', 'admin') }}</p>
                    </div>
                </div>
            </div>
            <nav class="p-4 space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg {{ request()->is('admin/dashboard') ? 'bg-orange-500' : 'hover:bg-gray-700' }} transition">
                    <i class="fas fa-tachometer-alt w-5"></i><span>Dashboard</span>
                </a>
                <a href="{{ route('admin.menu.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg {{ request()->is('admin/menu*') ? 'bg-orange-500' : 'hover:bg-gray-700' }} transition">
                    <i class="fas fa-book-open w-5"></i><span>Mess Menu</span>
                </a>
                <a href="{{ route('admin.slots.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg {{ request()->is('admin/slots*') ? 'bg-orange-500' : 'hover:bg-gray-700' }} transition">
                    <i class="fas fa-clock w-5"></i><span>Time Slots</span>
                </a>
                <a href="{{ route('admin.orders.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg {{ request()->is('admin/orders*') ? 'bg-orange-500' : 'hover:bg-gray-700' }} transition">
                    <i class="fas fa-shopping-bag w-5"></i><span>Orders</span>
                </a>
                <a href="{{ route('admin.students.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg {{ request()->is('admin/students*') ? 'bg-orange-500' : 'hover:bg-gray-700' }} transition">
                    <i class="fas fa-users w-5"></i><span>Students</span>
                </a>
            </nav>
            <div class="absolute bottom-0 left-0 w-64 p-4 border-t border-gray-700">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button class="w-full flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-red-600 transition text-gray-300 hover:text-white">
                        <i class="fas fa-sign-out-alt w-5"></i><span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <header class="bg-white shadow-sm px-6 py-4 flex justify-between items-center">
                <h1 class="text-xl font-semibold text-gray-700">@yield('page-title', 'Dashboard')</h1>
                <div class="flex items-center space-x-3 text-sm text-gray-500">
                    <i class="fas fa-calendar"></i>
                    <span>{{ now()->format('D, d M Y') }}</span>
                </div>
            </header>

            <main class="flex-1 p-6">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 flex justify-between">
                        <span><i class="fas fa-check-circle mr-2"></i>{{ session('success') }}</span>
                        <button onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
