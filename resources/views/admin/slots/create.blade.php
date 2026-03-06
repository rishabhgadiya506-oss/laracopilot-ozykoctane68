@extends('layouts.admin')
@section('page-title', 'Add Time Slot')
@section('content')
<div class="max-w-xl">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="font-bold text-gray-800 text-xl mb-5">Add Time Slot</h2>
        <form action="{{ route('admin.slots.store') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Meal Type *</label>
                <select name="meal_type" class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 focus:border-orange-400 focus:outline-none">
                    @foreach(['breakfast', 'lunch', 'snacks', 'dinner'] as $type)
                        <option value="{{ $type }}" {{ old('meal_type') === $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Start Time *</label>
                    <input type="time" name="start_time" value="{{ old('start_time') }}" class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 focus:border-orange-400 focus:outline-none">
                    @error('start_time')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">End Time *</label>
                    <input type="time" name="end_time" value="{{ old('end_time') }}" class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 focus:border-orange-400 focus:outline-none">
                    @error('end_time')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Max Capacity *</label>
                <input type="number" name="max_capacity" value="{{ old('max_capacity', 50) }}" min="1" max="500" class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 focus:border-orange-400 focus:outline-none">
                @error('max_capacity')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="flex items-center space-x-3 cursor-pointer">
                    <input type="checkbox" name="is_active" checked class="w-5 h-5 text-orange-500 rounded">
                    <span class="font-semibold text-gray-700">Active (visible to students)</span>
                </label>
            </div>
            <div class="flex space-x-3">
                <button type="submit" class="bg-orange-500 text-white px-6 py-2.5 rounded-xl font-semibold hover:bg-orange-600 transition">Create Slot</button>
                <a href="{{ route('admin.slots.index') }}" class="bg-gray-100 text-gray-700 px-6 py-2.5 rounded-xl font-semibold hover:bg-gray-200 transition">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
