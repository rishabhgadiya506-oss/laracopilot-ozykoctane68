@extends('layouts.admin')
@section('page-title', 'Time Slot Management')
@section('content')
<div class="flex justify-between items-center mb-6">
    <div><h2 class="text-xl font-bold text-gray-800">Time Slots</h2><p class="text-gray-500 text-sm">Control capacity per pickup time slot</p></div>
    <a href="{{ route('admin.slots.create') }}" class="bg-orange-500 text-white px-5 py-2.5 rounded-xl font-semibold hover:bg-orange-600 transition"><i class="fas fa-plus mr-2"></i>Add Slot</a>
</div>

@foreach(['breakfast', 'lunch', 'snacks', 'dinner'] as $mealType)
    @if(isset($slots[$mealType]) && $slots[$mealType]->count())
    <div class="bg-white rounded-xl shadow-sm overflow-hidden mb-6">
        <div class="bg-gray-50 px-6 py-3 border-b flex items-center space-x-2">
            <span class="text-xl">{{ $mealType === 'breakfast' ? '🌅' : ($mealType === 'lunch' ? '☀️' : ($mealType === 'snacks' ? '🍪' : '🌙')) }}</span>
            <h3 class="font-bold text-gray-700 capitalize">{{ $mealType }} Slots</h3>
        </div>
        <table class="min-w-full">
            <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-left">Time Slot</th>
                    <th class="px-6 py-3 text-left">Capacity</th>
                    <th class="px-6 py-3 text-left">Booked Today</th>
                    <th class="px-6 py-3 text-left">Available</th>
                    <th class="px-6 py-3 text-left">Status</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($slots[$mealType] as $slot)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-semibold text-sm">{{ $slot->display_time }}</td>
                    <td class="px-6 py-4 text-sm">{{ $slot->max_capacity }}</td>
                    <td class="px-6 py-4 text-sm">{{ $slot->today_bookings_count }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-2">
                            <div class="w-24 bg-gray-200 rounded-full h-2">
                                <div class="{{ $slot->is_full ? 'bg-red-500' : 'bg-green-500' }} h-2 rounded-full" style="width:{{ min(100, ($slot->today_bookings_count / $slot->max_capacity) * 100) }}%"></div>
                            </div>
                            <span class="text-sm {{ $slot->is_full ? 'text-red-600' : 'text-green-600' }} font-semibold">{{ $slot->available_spots }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4"><span class="px-2 py-1 rounded-full text-xs {{ $slot->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">{{ $slot->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('admin.slots.edit', $slot->id) }}" class="text-blue-600 hover:underline mr-3 text-sm">Edit</a>
                        <form action="{{ route('admin.slots.destroy', $slot->id) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline text-sm" onclick="return confirm('Delete slot?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
@endforeach
@endsection
