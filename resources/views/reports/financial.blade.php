@extends('layouts.admin')
@section('title', 'Financial Report - SMARTFEE PRO')
@section('page-title', 'Financial Report')

@section('content')
<div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-700 mb-6">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
        <div>
            <p class="text-3xl font-bold text-emerald-600 dark:text-emerald-400">{{ number_format($totalCollected, 0) }} RWF</p>
            <p class="text-sm text-gray-500">Total Collected</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('reports.financial.pdf', request()->query()) }}" class="px-5 py-2.5 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-xl text-sm font-medium hover:from-red-700 hover:to-red-800 transition-all shadow-lg shadow-red-600/20">
                <i class="fas fa-file-pdf mr-1"></i> Export PDF
            </a>
            <button onclick="window.print()" class="px-5 py-2.5 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-xl text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                <i class="fas fa-print mr-1"></i> Print
            </button>
        </div>
    </div>
    <form method="GET" class="flex flex-wrap gap-3">
        <input type="date" name="date_from" value="{{ request('date_from') }}" class="px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
        <input type="date" name="date_to" value="{{ request('date_to') }}" class="px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
        <select name="method" class="px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
            <option value="">All Methods</option>
            @foreach($methods as $method)
                <option value="{{ $method }}" {{ request('method') == $method ? 'selected' : '' }}>{{ $method }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl text-sm font-medium hover:bg-indigo-700 transition-colors">Filter</button>
        <a href="{{ route('reports.financial') }}" class="px-5 py-2.5 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-xl text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">Reset</a>
    </form>
</div>

<div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 dark:bg-gray-900/50 text-left">
                    <th class="px-6 py-4 font-semibold text-gray-600 text-xs uppercase">Date</th>
                    <th class="px-6 py-4 font-semibold text-gray-600 text-xs uppercase">Receipt</th>
                    <th class="px-6 py-4 font-semibold text-gray-600 text-xs uppercase">Student</th>
                    <th class="px-6 py-4 font-semibold text-gray-600 text-xs uppercase">Fee Type</th>
                    <th class="px-6 py-4 font-semibold text-gray-600 text-xs uppercase">Amount</th>
                    <th class="px-6 py-4 font-semibold text-gray-600 text-xs uppercase">Method</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                @forelse($payments as $payment)
                    <tr>
                        <td class="px-6 py-4 text-gray-500">{{ $payment->payment_date->format('d M Y') }}</td>
                        <td class="px-6 py-4 font-mono text-xs text-indigo-600">{{ $payment->receipt_number }}</td>
                        <td class="px-6 py-4 font-medium">{{ $payment->student->name ?? 'Deleted' }}</td>
                        <td class="px-6 py-4 text-gray-500">{{ $payment->fee?->category?->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 font-semibold text-emerald-600">{{ number_format($payment->amount_paid, 0) }} RWF</td>
                        <td class="px-6 py-4">{{ $payment->payment_method }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-12 text-center text-gray-500">No payments found for the selected filters.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
