@extends('layouts.admin')
@section('page-title', 'Mess Menu Management')
@section('content')
<div class="flex justify-between items-center mb-6">
    <div><h2 class="text-xl font-bold text-gray-800">Mess Menu</h2><p class="text-gray-500 text-sm">Manage daily meal menus</p></div>
    <a href="{{ route('admin.menu.create') }}" class="bg-orange-500 text-white px-5 py-2.5 rounded-xl font-semibold hover:bg-orange-600 transition"><i class="fas fa-plus mr-2"></i>Add Menu Item</a>
</div>
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="min-w-full">
        <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
            <tr>
                <th class="px-6 py-3 text-left">Date</th>
                <th class="px-6 py-3 text-left">Day</th>
                <th class="px-6 py-3 text-left">Meal Type</th>
                <th class="px-6 py-3 text-left">Items</th>
                <th class="px-6 py-3 text-left">Price</th>
                <th class="px-6 py-3 text-left">Status</th>
                <th class="px-6 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($menus as $menu)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 text-sm">{{ \Carbon\Carbon::parse($menu->date)->format('d M Y') }}</td>
                <td class="px-6 py-4 text-sm">{{ $menu->day_of_week }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 rounded-full text-xs font-bold capitalize
                        @if($menu->meal_type === 'breakfast') bg-yellow-100 text-yellow-700
                        @elseif($menu->meal_type === 'lunch') bg-green-100 text-green-700
                        @elseif($menu->meal_type === 'snacks') bg-orange-100 text-orange-700
                        @else bg-blue-100 text-blue-700 @endif">{{ $menu->meal_type }}</span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-600 max-w-xs">{{ implode(', ', array_slice($menu->items, 0, 3)) }}{{ count($menu->items) > 3 ? '...' : '' }}</td>
                <td class="px-6 py-4 text-sm font-bold">₹{{ number_format($menu->price, 2) }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 rounded-full text-xs {{ $menu->is_available ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $menu->is_available ? 'Available' : 'Unavailable' }}
                    </span>
                </td>
                <td class="px-6 py-4 text-right">
                    <a href="{{ route('admin.menu.edit', $menu->id) }}" class="text-blue-600 hover:underline mr-3 text-sm">Edit</a>
                    <form action="{{ route('admin.menu.destroy', $menu->id) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline text-sm" onclick="return confirm('Delete this menu item?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="px-6 py-8 text-center text-gray-400">No menu items yet. <a href="{{ route('admin.menu.create') }}" class="text-orange-500 hover:underline">Add one</a></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $menus->links() }}</div>
@endsection
