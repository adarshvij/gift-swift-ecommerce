@extends('layouts.main')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">Manage Users</h1>
            <p class="text-gray-500 mt-2">View and manage roles for all registered users in your application.</p>
        </div>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100">
                        <th class="py-5 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="py-5 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="py-5 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Current Role</th>
                        <th class="py-5 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Registered At</th>
                        <th class="py-5 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($users as $user)
                        <tr class="hover:bg-pink-50/30 transition-colors group">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-pink-100 to-violet-100 flex items-center justify-center text-pink-600 font-bold border border-pink-200">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <span class="font-semibold text-gray-900">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-gray-600">
                                {{ $user->email }}
                            </td>
                            <td class="py-4 px-6">
                                @if($user->is_admin)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-violet-100 text-violet-700 border border-violet-200">
                                        Admin
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700 border border-gray-200">
                                        Customer
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-gray-500 text-sm">
                                {{ $user->created_at->format('M d, Y') }}
                            </td>
                            <td class="py-4 px-6 text-right">
                                <form method="POST" action="/admin/users/{{ $user->id }}/toggle-admin" class="inline-block">
                                    @csrf
                                    @if(auth()->id() === $user->id)
                                        <span class="text-xs text-gray-400 italic mr-2">You (Admin)</span>
                                    @else
                                        @if($user->is_admin)
                                            <button type="submit" onclick="return confirm('Are you sure you want to remove admin privileges from {{ $user->name }}?')" class="text-sm px-4 py-2 bg-white border border-red-200 text-red-600 hover:bg-red-50 hover:border-red-300 rounded-xl font-medium transition-all">
                                                Remove Admin
                                            </button>
                                        @else
                                            <button type="submit" onclick="return confirm('Are you sure you want to make {{ $user->name }} an Admin?')" class="text-sm px-4 py-2 bg-gradient-to-r from-pink-500 to-violet-500 text-white hover:opacity-90 rounded-xl font-medium shadow-md shadow-pink-500/20 transition-all transform hover:-translate-y-0.5">
                                                Make Admin
                                            </button>
                                        @endif
                                    @endif
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-gray-500">
                                <div class="text-4xl mb-3">👥</div>
                                <p class="text-lg font-medium">No users found.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
