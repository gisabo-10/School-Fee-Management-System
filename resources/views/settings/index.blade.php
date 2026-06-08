@extends('layouts.admin')

@section('title', 'School Settings - SMARTFEE PRO')

@section('page_title', 'School Settings')

@section('content')
<div class="space-y-6">
    <!-- School Profile -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700 overflow-hidden">
        <div class="p-6 border-b border-slate-200 dark:border-slate-700">
            <h3 class="text-lg font-semibold text-slate-800 dark:text-white flex items-center gap-2">
                <i class="fas fa-school text-indigo-500"></i>
                School Profile
            </h3>
        </div>
        <div class="p-6">
            <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="school_name" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">School Name</label>
                        <input type="text" name="school_name" id="school_name" value="{{ $settings['school_name'] ?? 'SMARTFEE PRO School' }}" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="school_address" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Address</label>
                        <input type="text" name="school_address" id="school_address" value="{{ $settings['school_address'] ?? 'Huye District, Rwanda' }}" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="school_phone" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Phone</label>
                        <input type="text" name="school_phone" id="school_phone" value="{{ $settings['school_phone'] ?? '+250 788 000 000' }}" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="school_email" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Email</label>
                        <input type="email" name="school_email" id="school_email" value="{{ $settings['school_email'] ?? 'info@smartfeepro.edu' }}" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="academic_year" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Academic Year</label>
                        <input type="text" name="academic_year" id="academic_year" value="{{ $settings['academic_year'] ?? '2025-2026' }}" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="school_logo" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">School Logo</label>
                        <input type="file" name="school_logo" id="school_logo" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    </div>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-6 py-3 bg-gradient-to-r from-indigo-600 to-indigo-500 text-white rounded-xl font-semibold hover:from-indigo-700 hover:to-indigo-600 transition-all duration-200 shadow-lg shadow-indigo-200 dark:shadow-indigo-900/30">
                        <i class="fas fa-save mr-2"></i>Save Settings
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- User Management -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700 overflow-hidden">
        <div class="p-6 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
            <h3 class="text-lg font-semibold text-slate-800 dark:text-white flex items-center gap-2">
                <i class="fas fa-users-cog text-emerald-500"></i>
                User Management
            </h3>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                            <th class="pb-3 font-medium">User</th>
                            <th class="pb-3 font-medium">Email</th>
                            <th class="pb-3 font-medium">Role</th>
                            <th class="pb-3 font-medium">Status</th>
                            <th class="pb-3 font-medium">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                        @foreach($users as $user)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                            <td class="py-3 flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-xs font-bold">
                                    {{ substr($user->name, 0, 2) }}
                                </div>
                                <span class="font-medium text-slate-800 dark:text-white">{{ $user->name }}</span>
                            </td>
                            <td class="py-3 text-slate-600 dark:text-slate-400">{{ $user->email }}</td>
                            <td class="py-3">
                                <span class="px-3 py-1 rounded-full text-xs font-medium 
                                    @if($user->role === 'admin') bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-400
                                    @elseif($user->role === 'accountant') bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400
                                    @else bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-300
                                    @endif">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="py-3">
                                @if($user->is_locked)
                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">Locked</span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">Active</span>
                                @endif
                            </td>
                            <td class="py-3">
                                <div class="flex gap-2">
                                    @if($user->is_locked)
                                    <form action="{{ route('settings.users.unlock', $user) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="text-xs px-3 py-1.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg transition-colors">
                                            <i class="fas fa-unlock mr-1"></i>Unlock
                                        </button>
                                    </form>
                                    @endif
                                    @if($user->id !== auth()->id())
                                    <form action="{{ route('settings.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Delete this user?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs px-3 py-1.5 bg-red-500 hover:bg-red-600 text-white rounded-lg transition-colors">
                                            <i class="fas fa-trash mr-1"></i>Delete
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Database Backup -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700 overflow-hidden">
        <div class="p-6 border-b border-slate-200 dark:border-slate-700">
            <h3 class="text-lg font-semibold text-slate-800 dark:text-white flex items-center gap-2">
                <i class="fas fa-database text-amber-500"></i>
                Database Backup
            </h3>
        </div>
        <div class="p-6">
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('settings.backup') }}" class="px-6 py-3 bg-gradient-to-r from-amber-600 to-amber-500 text-white rounded-xl font-semibold hover:from-amber-700 hover:to-amber-600 transition-all duration-200 shadow-lg shadow-amber-200 dark:shadow-amber-900/30 inline-flex items-center gap-2">
                    <i class="fas fa-database mr-2"></i>Go to Backup Manager
                </a>
                <a href="{{ route('settings.school-profile') }}" class="px-6 py-3 bg-gradient-to-r from-emerald-600 to-emerald-500 text-white rounded-xl font-semibold hover:from-emerald-700 hover:to-emerald-600 transition-all duration-200 shadow-lg shadow-emerald-200 dark:shadow-emerald-900/30 inline-flex items-center gap-2">
                    <i class="fas fa-school mr-2"></i>School Profile
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
