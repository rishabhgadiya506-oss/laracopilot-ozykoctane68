@extends('layouts.app')
@section('title', 'Weekly Menu - MessMate')
@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800"><i class="fas fa-book-open mr-3 text-orange-500"></i>Weekly Mess Menu</h1>
    <p class="text-gray-500 mt-1">Plan your meals ahead for the week</p>
</div>

@forelse($weekMenu as $day)
<div class="bg-white rounded-2xl shadow-sm mb-6 overflow-hidden">
    <div class="bg-gradient-to-r from-orange-500 to-red-500 px-6 py-3 text-white flex justify-between items-center">
        <h2 class="font-bold text-lg">{{ $day['date']->format('l') }}</h2>
        <span class="text-orange-200 text-sm">{{ $day['date']->format('d M Y') }}</span>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-0 divide-x">
        @foreach(['breakfast', 'lunch', 'snacks', 'dinner'] as $mealType)
            @php $mealMenu = $day['menus']->where('meal_type', $mealType)->first(); @endphp
            <div class="p-5">
                <div class="flex items-center space-x-2 mb-3">
                    <span class="text-2xl">{{ $mealType === 'breakfast' ? '🌅' : ($mealType === 'lunch' ? '☀️' : ($mealType === 'snacks' ? '🍪' : '🌙')) }}</span>
                    <div>
                        <p class="font-bold text-gray-800 capitalize">{{ $mealType }}</p>
                        @if($mealMenu) <p class="text-green-600 text-sm font-semibold">₹{{ number_format($mealMenu->price, 0) }}</p> @endif
                    </div>
                </div>
                @if($mealMenu)
                    <ul class="text-sm text-gray-600 space-y-1">
                        @foreach($mealMenu->items as $item)
                            <li class="flex items-center"><i class="fas fa-dot-circle text-orange-300 text-xs mr-2"></i>{{ $item }}</li>
                        @endforeach
                    </ul>
                    @if($mealMenu->special_note)
                        <p class="text-xs text-orange-600 mt-2 bg-orange-50 px-2 py-1 rounded"><i class="fas fa-star mr-1"></i>{{ $mealMenu->special_note }}</p>
                    @endif
                @else
                    <p class="text-gray-400 text-sm italic">Not scheduled</p>
                @endif
            </div>
        @endforeach
    </div>
</div>
@empty
<div class="bg-white rounded-2xl p-16 text-center">
    <i class="fas fa-calendar-times text-6xl text-gray-200 mb-4"></i>
    <h3 class="text-xl font-semibold text-gray-600">No menu scheduled for this week</h3>
    <p class="text-gray-400 mt-2">Check back later or contact the mess office</p>
</div>
@endforelse
@endsection
