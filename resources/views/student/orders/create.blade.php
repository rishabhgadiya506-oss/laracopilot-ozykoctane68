@extends('layouts.app')
@section('title', 'Place Order - MessMate')
@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800"><i class="fas fa-shopping-cart mr-3 text-orange-500"></i>Place Your Order</h1>
        <p class="text-gray-500 mt-1">Select your meal, time slot, and pickup location</p>
    </div>

    <form action="{{ route('order.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Step 1: Meal Selection -->
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <h2 class="text-lg font-bold mb-4 text-gray-800"><span class="bg-orange-500 text-white w-7 h-7 rounded-full inline-flex items-center justify-center text-sm mr-2">1</span>Select Meal Type</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                @foreach(['breakfast', 'lunch', 'snacks', 'dinner'] as $type)
                <label class="cursor-pointer">
                    <input type="radio" name="meal_type" value="{{ $type }}" class="hidden peer" onchange="loadSlots('{{ $type }}')" {{ old('meal_type') === $type ? 'checked' : '' }}>
                    <div class="border-2 border-gray-200 peer-checked:border-orange-500 peer-checked:bg-orange-50 rounded-xl p-4 text-center transition">
                        <span class="text-3xl block mb-1">{{ $type === 'breakfast' ? '🌅' : ($type === 'lunch' ? '☀️' : ($type === 'snacks' ? '🍪' : '🌙')) }}</span>
                        <p class="font-semibold text-gray-700 capitalize">{{ $type }}</p>
                        @if(isset($todayMenu[$type]))
                            <p class="text-xs text-green-600 mt-1">₹{{ number_format($todayMenu[$type]->first()->price, 0) }}</p>
                        @else
                            <p class="text-xs text-gray-400 mt-1">Not available</p>
                        @endif
                    </div>
                </label>
                @endforeach
            </div>
            @error('meal_type')<p class="text-red-500 text-sm mt-2">{{ $message }}</p>@enderror
        </div>

        <!-- Step 2: Menu Items -->
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <h2 class="text-lg font-bold mb-4 text-gray-800"><span class="bg-orange-500 text-white w-7 h-7 rounded-full inline-flex items-center justify-center text-sm mr-2">2</span>Select Menu Items</h2>
            @foreach($todayMenu as $mealType => $menus)
                @foreach($menus as $menu)
                <div class="meal-items-group" data-meal="{{ $mealType }}" style="display:none">
                    <label class="flex items-center justify-between p-4 border-2 border-gray-200 hover:border-orange-300 rounded-xl cursor-pointer mb-3 transition">
                        <div class="flex items-center space-x-3">
                            <input type="checkbox" name="menu_items[]" value="{{ $menu->id }}" class="w-5 h-5 text-orange-500 rounded">
                            <div>
                                <p class="font-semibold text-gray-800 capitalize">{{ $mealType }} Meal</p>
                                <p class="text-sm text-gray-500">{{ implode(', ', array_slice($menu->items, 0, 4)) }}</p>
                            </div>
                        </div>
                        <span class="font-bold text-green-600">₹{{ number_format($menu->price, 0) }}</span>
                    </label>
                </div>
                @endforeach
            @endforeach
            <p class="text-gray-400 text-sm" id="noItemsMsg">Select a meal type above to see available items.</p>
            @error('menu_items')<p class="text-red-500 text-sm mt-2">{{ $message }}</p>@enderror
        </div>

        <!-- Step 3: Time Slot -->
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <h2 class="text-lg font-bold mb-4 text-gray-800"><span class="bg-orange-500 text-white w-7 h-7 rounded-full inline-flex items-center justify-center text-sm mr-2">3</span>Choose Pickup Time Slot</h2>
            <div id="slotsContainer">
                <p class="text-gray-400 text-sm">Select a meal type to see available time slots.</p>
            </div>
            <input type="hidden" name="time_slot_id" id="selectedSlot" value="{{ old('time_slot_id') }}">
            @error('time_slot_id')<p class="text-red-500 text-sm mt-2">{{ $message }}</p>@enderror
        </div>

        <!-- Step 4: Pickup Location -->
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <h2 class="text-lg font-bold mb-4 text-gray-800"><span class="bg-orange-500 text-white w-7 h-7 rounded-full inline-flex items-center justify-center text-sm mr-2">4</span>Pickup Location</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <label class="cursor-pointer">
                    <input type="radio" name="pickup_location" value="mess_hall" class="hidden peer" {{ old('pickup_location', 'mess_hall') === 'mess_hall' ? 'checked' : '' }}>
                    <div class="border-2 border-gray-200 peer-checked:border-orange-500 peer-checked:bg-orange-50 rounded-xl p-4 text-center transition">
                        <i class="fas fa-store text-2xl text-orange-400 mb-2"></i>
                        <p class="font-semibold text-gray-700">Mess Hall</p>
                        <p class="text-xs text-gray-400">Collect at counter</p>
                    </div>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="pickup_location" value="hostel_floor" class="hidden peer" {{ old('pickup_location') === 'hostel_floor' ? 'checked' : '' }}>
                    <div class="border-2 border-gray-200 peer-checked:border-orange-500 peer-checked:bg-orange-50 rounded-xl p-4 text-center transition">
                        <i class="fas fa-building text-2xl text-blue-400 mb-2"></i>
                        <p class="font-semibold text-gray-700">Hostel Floor</p>
                        <p class="text-xs text-gray-400">Block {{ $student->hostel_block }}, Floor {{ $student->floor_number }}</p>
                    </div>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="pickup_location" value="classroom" class="hidden peer" {{ old('pickup_location') === 'classroom' ? 'checked' : '' }}>
                    <div class="border-2 border-gray-200 peer-checked:border-orange-500 peer-checked:bg-orange-50 rounded-xl p-4 text-center transition">
                        <i class="fas fa-graduation-cap text-2xl text-purple-400 mb-2"></i>
                        <p class="font-semibold text-gray-700">Classroom</p>
                        <p class="text-xs text-gray-400">Specify room below</p>
                    </div>
                </label>
            </div>
            <div class="mt-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Pickup Details (optional)</label>
                <input type="text" name="pickup_details" value="{{ old('pickup_details') }}" placeholder="e.g. Room 201, CS Dept" class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:border-orange-400 focus:outline-none">
            </div>
            @error('pickup_location')<p class="text-red-500 text-sm mt-2">{{ $message }}</p>@enderror
        </div>

        <!-- Special Instructions -->
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <label class="block text-sm font-semibold text-gray-700 mb-2"><i class="fas fa-comment mr-2 text-orange-400"></i>Special Instructions (optional)</label>
            <textarea name="special_instructions" rows="2" placeholder="Any dietary restrictions or special requests..." class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:border-orange-400 focus:outline-none">{{ old('special_instructions') }}</textarea>
        </div>

        <button type="submit" class="w-full bg-gradient-to-r from-orange-500 to-red-600 text-white py-4 rounded-xl font-bold text-lg hover:from-orange-600 hover:to-red-700 transition shadow-lg">
            <i class="fas fa-arrow-right mr-2"></i>Proceed to Payment
        </button>
    </form>
</div>

<script>
function loadSlots(mealType) {
    // Show/hide menu items
    document.querySelectorAll('.meal-items-group').forEach(el => el.style.display = 'none');
    document.querySelectorAll(`.meal-items-group[data-meal="${mealType}"]`).forEach(el => el.style.display = 'block');
    document.getElementById('noItemsMsg').style.display = 'none';

    // Load slots via AJAX
    fetch(`/slots/availability?meal_type=${mealType}`)
        .then(r => r.json())
        .then(slots => {
            const container = document.getElementById('slotsContainer');
            if (slots.length === 0) {
                container.innerHTML = '<p class="text-gray-400">No slots available for this meal.</p>';
                return;
            }
            container.innerHTML = '<div class="grid grid-cols-1 md:grid-cols-3 gap-3">' + slots.map(slot => `
                <button type="button" onclick="selectSlot(${slot.id}, this)" ${slot.is_full ? 'disabled' : ''}
                    class="slot-btn border-2 ${slot.is_full ? 'border-gray-200 bg-gray-50 opacity-50 cursor-not-allowed' : 'border-gray-200 hover:border-orange-400 cursor-pointer'} rounded-xl p-4 text-left transition">
                    <p class="font-semibold text-gray-800">${slot.display_time}</p>
                    <p class="text-sm ${slot.is_full ? 'text-red-500' : 'text-green-600'}">${slot.is_full ? 'Full' : slot.available_spots + ' spots left'}</p>
                    <div class="mt-2 bg-gray-200 rounded-full h-1.5">
                        <div class="bg-${slot.is_full ? 'red' : 'green'}-500 h-1.5 rounded-full" style="width:${Math.min(100, ((slot.max_capacity - slot.available_spots) / slot.max_capacity) * 100)}%"></div>
                    </div>
                </button>
            `).join('') + '</div>';
        });
}

function selectSlot(id, btn) {
    document.querySelectorAll('.slot-btn').forEach(b => b.classList.remove('border-orange-500', 'bg-orange-50'));
    btn.classList.add('border-orange-500', 'bg-orange-50');
    document.getElementById('selectedSlot').value = id;
}
</script>
@endsection
