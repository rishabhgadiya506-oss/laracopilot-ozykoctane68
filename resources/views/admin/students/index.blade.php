@extends('layouts.admin')
@section('page-title', 'Student Management')
@section('content')
<div class="mb-6"><h2 class="text-xl font-bold text-gray-800">Students</h2><p class="text-gray-500 text-sm">Manage registered students and mess balances</p></div>
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="min-w-full">
        <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
            <tr>
                <th class="px-6 py-3 text-left">Student</th>
                <th class="px-6 py-3 text-left">Student ID</th>
                <th class="px-6 py-3 text-left">Room</th>
                <th class="px-6 py-3 text-left">Mess Balance</th>
                <th class="px-6 py-3 text-left">Total Orders</th>
                <th class="px-6 py-3 text-left">Status</th>
                <th class="px-6 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($students as $student)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center text-orange-600 font-bold text-sm">{{ substr($student->name, 0, 1) }}</div>
                        <div>
                            <div class="text-sm font-semibold">{{ $student->name }}</div>
                            <div class="text-xs text-gray-400">{{ $student->email }}</div>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 text-sm font-mono">{{ $student->student_id }}</td>
                <td class="px-6 py-4 text-sm">Blk {{ $student->hostel_block }}, Fl {{ $student->floor_number }}, Rm {{ $student->room_number }}</td>
                <td class="px-6 py-4 text-sm font-bold {{ $student->mess_balance < 100 ? 'text-red-600' : 'text-green-600' }}">₹{{ number_format($student->mess_balance, 2) }}</td>
                <td class="px-6 py-4 text-sm">{{ $student->orders_count }}</td>
                <td class="px-6 py-4"><span class="px-2 py-1 rounded-full text-xs {{ $student->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ $student->is_active ? 'Active' : 'Inactive' }}</span></td>
                <td class="px-6 py-4 text-right"><a href="{{ route('admin.students.show', $student->id) }}" class="text-blue-600 hover:underline text-sm">View</a></td>
            </tr>
            @empty
            <tr><td colspan="7" class="px-6 py-8 text-center text-gray-400">No students registered yet</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $students->links() }}</div>
@endsection
