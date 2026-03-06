<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - MessMate</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-gray-900 to-gray-800 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full mx-4">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            <div class="bg-gradient-to-r from-gray-800 to-gray-900 p-8 text-white text-center">
                <i class="fas fa-user-shield text-4xl mb-3 text-orange-400"></i>
                <h1 class="text-2xl font-bold">Mess Admin Panel</h1>
                <p class="text-gray-400 mt-1">Administrator Access Only</p>
            </div>
            @if($errors->any())
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-6 py-3">
                    {{ $errors->first() }}
                </div>
            @endif
            <form action="/admin/login" method="POST" class="p-8 space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Admin Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:border-orange-400 focus:outline-none" placeholder="admin@mess.edu">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                    <input type="password" name="password" class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:border-orange-400 focus:outline-none" placeholder="Admin password">
                </div>
                <button type="submit" class="w-full bg-gradient-to-r from-gray-800 to-gray-900 text-white py-4 rounded-xl font-bold hover:from-gray-700 hover:to-gray-800 transition">
                    <i class="fas fa-sign-in-alt mr-2"></i>Admin Login
                </button>
            </form>
            <div class="px-8 pb-6">
                <div class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                    <p class="text-sm font-bold text-gray-700 mb-2"><i class="fas fa-key mr-1 text-orange-500"></i>Admin Credentials</p>
                    <div class="text-xs text-gray-600 space-y-1">
                        <p><strong>admin@mess.edu</strong> / <strong>admin123</strong> (Administrator)</p>
                        <p><strong>manager@mess.edu</strong> / <strong>manager123</strong> (Manager)</p>
                        <p><strong>supervisor@mess.edu</strong> / <strong>super123</strong> (Supervisor)</p>
                    </div>
                </div>
                <p class="text-center mt-4"><a href="{{ route('login') }}" class="text-orange-500 text-sm hover:underline"><i class="fas fa-arrow-left mr-1"></i>Back to Student Login</a></p>
            </div>
        </div>
    </div>
</body>
</html>
