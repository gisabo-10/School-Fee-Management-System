@extends('layouts.admin')
@section('title', 'Reports - SMARTFEE PRO')
@section('page-title', 'Reports')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <a href="{{ route('reports.financial') }}" class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-700 hover:shadow-lg hover:-translate-y-1 transition-all group">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-100 to-teal-100 dark:from-emerald-900/30 dark:to-teal-900/30 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
            <i class="fas fa-chart-line text-2xl text-emerald-600 dark:text-emerald-400"></i>
        </div>
        <h3 class="font-semibold text-gray-900 dark:text-white">Financial Report</h3>
        <p class="text-sm text-gray-500 mt-1">View income, expenses, and collection summaries with date filtering</p>
        <span class="inline-block mt-4 text-xs font-medium text-indigo-600 dark:text-indigo-400 group-hover:underline">View Report →</span>
    </a>

    <a href="{{ route('reports.students') }}" class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-700 hover:shadow-lg hover:-translate-y-1 transition-all group">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-100 to-indigo-100 dark:from-blue-900/30 dark:to-indigo-900/30 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
            <i class="fas fa-user-graduate text-2xl text-blue-600 dark:text-blue-400"></i>
        </div>
        <h3 class="font-semibold text-gray-900 dark:text-white">Student Balance Report</h3>
        <p class="text-sm text-gray-500 mt-1">View all student balances, payments, and outstanding fees</p>
        <span class="inline-block mt-4 text-xs font-medium text-indigo-600 dark:text-indigo-400 group-hover:underline">View Report →</span>
    </a>

    <a href="{{ route('reports.class-performance') }}" class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-700 hover:shadow-lg hover:-translate-y-1 transition-all group">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-purple-100 to-pink-100 dark:from-purple-900/30 dark:to-pink-900/30 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
            <i class="fas fa-trophy text-2xl text-purple-600 dark:text-purple-400"></i>
        </div>
        <h3 class="font-semibold text-gray-900 dark:text-white">Class Performance</h3>
        <p class="text-sm text-gray-500 mt-1">Compare fee collection performance across all classes</p>
        <span class="inline-block mt-4 text-xs font-medium text-indigo-600 dark:text-indigo-400 group-hover:underline">View Report →</span>
    </a>
</div>
@endsection
