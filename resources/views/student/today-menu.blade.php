@extends('layouts.app')
@section('title', "Today's Menu - MessMate")
@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold text-gray-800"><i class="fas fa-calendar-day mr-3 text-orange-500"></i>Today's Menu</h1>
        <p class="text-gray-500 mt-1">{{ now()->format('l, d M Y') }}</p>
    </div>
    <a href="{{ route('order.create') }}" class="bg-gradient-to-r from-orange-500 to-red-600 text-white px-6 py-3 rounded-xl font-bold hover:from-orange-600 hover:to-red-700 transition">
        <i class="fas fa-plus-circle mr-2"></i>Order Now
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @foreach(['breakfast', 'lunch', 'snacks', 'dinner'] as $mealType)
        @if(isset($todayMenu[$mealType]))
            @php $menu = $todayMenu[$mealType]->first(); @endphp
            <div class="bg-white rounded-2xl shadow-sm overflow-hidden meal-card">
                <div class="p-5 border-b flex justify-between items-center
                    @if($mealType === 'breakfast') bg-yellow-50
                    @elseif($mealType === 'lunch') bg-green-50
                    @elseif($mealType === 'snacks') bg-orange-50
                    @else bg-blue-50 @endif">
                    <div class="flex items-center space-x-3">
                        <span class="text-3xl">{{ $mealType === 'breakfast' ? '🌅' : ($mealType === 'lunch' ? '☀️' : ($mealType === 'snacks' ? '🍪' : '🌙')) }}</span>
                        <div>
                            <h2 class="text-xl font-bold text-gray-800 capitalize">{{ $mealType }}</h2>
                            <p class="text-sm text-gray-500">
                                @if($mealType === 'breakfast') 7:00 AM – 9:00 AM
                                @elseif($mealType === 'lunch') 12:00 PM – 2:00 PM
                                @elseif($mealType === 'snacks') 4:00 PM – 6:00 PM
                                @else 7:00 PM – 9:00 PM @endif
                            </p>
                        </div>
                    </div>
                    <span class="text-2xl font-bold text-green-600">₹{{ number_format($menu->price, 0) }}</span>
                </div>
                <div class="p-5">
                    <ul class="space-y-2">
                        @foreach($menu->items as $item)
                            <li class="flex items-center text-gray-700">
                                <i class="fas fa-check-circle text-green-400 mr-3 flex-shrink-0"></i>{{ $item }}
                            </li>
                        @endforeach
                    </ul>
                    @if($menu->special_note)
                        <div class="mt-4 bg-orange-50 border border-orange-200 rounded-lg px-3 py-2 text-sm text-orange-700">
                            <i class="fas fa-star mr-1"></i>{{ $menu->special_note }}
                        </div>
                    @endif
                </div>
            </div>
        @else
            <div class="bg-white rounded-2xl shadow-sm p-8 text-center opacity-50">
                <span class="text-4xl">{{ $mealType === 'breakfast' ? '🌅' : ($mealType === 'lunch' ? '☀️' : ($mealType === 'snacks' ? '🍪' : '🌙')) }}</span>
                <p class="font-bold text-gray-600 capitalize mt-2">{{ $mealType }}</p>
                <p class="text-sm text-gray-400">Not scheduled today</p>
            </div>
        @endif
    @endforeach
</div>
@endsection
