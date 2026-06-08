@extends('layouts.admin')
@section('title', 'Notifications - SMARTFEE PRO')
@section('page-title', 'Notifications')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <p class="text-sm text-gray-500"><span class="font-semibold text-indigo-600 dark:text-indigo-400">{{ $unreadCount }}</span> unread notifications</p>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('notifications.mark-all-read') }}" class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-xl text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
            <i class="fas fa-check-double mr-1"></i> Mark All Read
        </a>
        <a href="{{ route('notifications.create') }}" class="px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl text-sm font-medium hover:from-indigo-700 hover:to-purple-700 transition-all shadow-lg shadow-indigo-600/20">
            <i class="fas fa-plus mr-1"></i> New Notification
        </a>
    </div>
</div>

<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
    @forelse($notifications as $notification)
        <div class="p-5 border-b border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors {{ !$notification->is_read ? 'bg-indigo-50/50 dark:bg-indigo-900/10' : '' }}">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white shrink-0
                    {{ $notification->type === 'danger' ? 'bg-red-500' : ($notification->type === 'warning' ? 'bg-yellow-500' : ($notification->type === 'success' ? 'bg-emerald-500' : 'bg-indigo-500')) }}">
                    <i class="fas {{ $notification->type === 'danger' ? 'fa-exclamation-triangle' : ($notification->type === 'warning' ? 'fa-clock' : ($notification->type === 'success' ? 'fa-check-circle' : 'fa-info-circle')) }}"></i>
                </div>
                <div class="flex-1">
                    <div class="flex items-center justify-between">
                        <h4 class="font-medium text-gray-900 dark:text-white {{ !$notification->is_read ? 'font-semibold' : '' }}">{{ $notification->title }}</h4>
                        <span class="text-xs text-gray-400">{{ $notification->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ $notification->message }}</p>
                    <div class="flex items-center gap-3 mt-3">
                        <span class="text-[10px] uppercase tracking-wider font-medium px-2 py-0.5 rounded-full
                            {{ $notification->type === 'danger' ? 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400' : ($notification->type === 'warning' ? 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400' : ($notification->type === 'success' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400' : 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-400')) }}">
                            {{ ucfirst($notification->type) }}
                        </span>
                        @if(!$notification->is_read)
                            <form method="POST" action="{{ route('notifications.mark-read', $notification) }}">
                                @csrf
                                <button type="submit" class="text-xs text-indigo-600 dark:text-indigo-400 hover:underline">Mark as read</button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('notifications.destroy', $notification) }}" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-500 hover:underline">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="p-12 text-center text-gray-500">
            <i class="fas fa-bell-slash text-5xl mb-4 text-gray-300 dark:text-gray-600"></i>
            <p class="font-medium">No notifications</p>
        </div>
    @endforelse
    <div class="px-5 py-4 border-t border-gray-100 dark:border-gray-700">{{ $notifications->links() }}</div>
</div>
@endsection
