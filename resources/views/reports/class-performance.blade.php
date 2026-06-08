@extends('layouts.admin')
@section('title', 'Class Performance - SMARTFEE PRO')
@section('page-title', 'Class Performance')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    @foreach($data as $class)
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-100 to-purple-100 dark:from-indigo-900/30 dark:to-purple-900/30 flex items-center justify-center">
                        <span class="font-bold text-indigo-600 dark:text-indigo-400">{{ $class['class'] }}</span>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900 dark:text-white">Class {{ $class['class'] }}</h3>
                        <p class="text-xs text-gray-500">{{ $class['students'] }} students</p>
                    </div>
                </div>
                <span class="text-2xl font-bold {{ $class['percentage'] >= 80 ? 'text-emerald-600' : ($class['percentage'] >= 50 ? 'text-yellow-600' : 'text-red-600') }}">
                    {{ $class['percentage'] }}%
                </span>
            </div>
            <div class="h-4 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden mb-4">
                <div class="h-full rounded-full transition-all duration-1000 {{ $class['percentage'] >= 80 ? 'bg-gradient-to-r from-emerald-400 to-emerald-600' : ($class['percentage'] >= 50 ? 'bg-gradient-to-r from-yellow-400 to-orange-500' : 'bg-gradient-to-r from-red-400 to-red-600') }}" style="width: {{ $class['percentage'] }}%"></div>
            </div>
            <div class="grid grid-cols-3 gap-4 text-center">
                <div class="p-3 bg-gray-50 dark:bg-gray-900/50 rounded-xl">
                    <p class="text-sm font-bold text-gray-900 dark:text-white">{{ number_format($class['total_fees'], 0) }}</p>
                    <p class="text-[10px] text-gray-500">Total Fees</p>
                </div>
                <div class="p-3 bg-gray-50 dark:bg-gray-900/50 rounded-xl">
                    <p class="text-sm font-bold text-emerald-600">{{ number_format($class['total_paid'], 0) }}</p>
                    <p class="text-[10px] text-gray-500">Paid</p>
                </div>
                <div class="p-3 bg-gray-50 dark:bg-gray-900/50 rounded-xl">
                    <p class="text-sm font-bold text-red-600">{{ number_format($class['balance'], 0) }}</p>
                    <p class="text-[10px] text-gray-500">Balance</p>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
