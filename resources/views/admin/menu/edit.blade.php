@extends('layouts.admin')
@section('page-title', 'Edit Menu Item')
@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="font-bold text-gray-800 text-xl mb-5">Edit Menu Item</h2>
        <form action="{{ route('admin.menu.update', $menu->id) }}" method="POST" class="space-y-5">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Date *</label>
                    <input type="date" name="date" value="{{ old('date', \Carbon\Carbon::parse($menu->date)->format('Y-m-d')) }}" class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 focus:border-orange-400 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Meal Type *</label>
                    <select name="meal_type" class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 focus:border-orange-400 focus:outline-none">
                        @foreach(['breakfast', 'lunch', 'snacks', 'dinner'] as $type)
                            <option value="{{ $type }}" {{ old('meal_type', $menu->meal_type) === $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Menu Items * <span class="text-gray-400 font-normal">(comma separated)</span></label>
                <textarea name="items" rows="3" class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 focus:border-orange-400 focus:outline-none">{{ old('items', implode(', ', $menu->items)) }}</textarea>
            </div>
            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Price (₹) *</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price', $menu->price) }}" class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 focus:border-orange-400 focus:outline-none">
                </div>
                <div class="flex items-center mt-6">
                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="checkbox" name="is_available" {{ $menu->is_available ? 'checked' : '' }} class="w-5 h-5 text-orange-500 rounded">
                        <span class="font-semibold text-gray-700">Available for ordering</span>
                    </label>
                </div>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Special Note</label>
                <input type="text" name="special_note" value="{{ old('special_note', $menu->special_note) }}" class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 focus:border-orange-400 focus:outline-none">
            </div>
            <div class="flex space-x-3">
                <button type="submit" class="bg-orange-500 text-white px-6 py-2.5 rounded-xl font-semibold hover:bg-orange-600 transition">Update Menu</button>
                <a href="{{ route('admin.menu.index') }}" class="bg-gray-100 text-gray-700 px-6 py-2.5 rounded-xl font-semibold hover:bg-gray-200 transition">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
