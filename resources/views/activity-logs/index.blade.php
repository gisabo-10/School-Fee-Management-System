@extends('layouts.admin')

@section('title', 'Activity Logs - SMARTFEE PRO')

@section('page_title', 'Activity Logs')

@section('content')
<div class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700 overflow-hidden">
    <div class="p-6 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
        <h3 class="text-lg font-semibold text-slate-800 dark:text-white flex items-center gap-2">
            <i class="fas fa-history text-indigo-500"></i>
            User Activity Log
        </h3>
        <div class="flex gap-2">
            <form action="{{ route('activity-logs.clear') }}" method="POST" onsubmit="return confirm('Clear all activity logs?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-xl text-sm font-medium transition-colors">
                    <i class="fas fa-trash mr-1"></i> Clear All
                </button>
            </form>
        </div>
    </div>
    <div class="p-6">
        <div class="space-y-3">
            @forelse($logs as $log)
            <div class="flex items-start gap-4 p-4 rounded-xl bg-slate-50 dark:bg-slate-700/50 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-user text-white text-sm"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-slate-800 dark:text-white">
                        {{ $log->user ? $log->user->name : 'System' }}
                    </p>
                    <p class="text-sm text-slate-600 dark:text-slate-400">{{ $log->action }}</p>
                    <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">
                        <i class="far fa-clock mr-1"></i>{{ $log->created_at->diffForHumans() }}
                    </p>
                </div>
                <span class="text-xs text-slate-400 dark:text-slate-500 flex-shrink-0">
                    {{ $log->created_at->format('M d, H:i') }}
                </span>
            </div>
            @empty
            <div class="text-center py-12 text-slate-400">
                <i class="fas fa-inbox text-4xl mb-3"></i>
                <p>No activity logs yet.</p>
            </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection
