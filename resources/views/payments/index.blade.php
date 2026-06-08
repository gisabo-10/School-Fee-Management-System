@extends('layouts.admin')
@section('title', 'Payments - SMARTFEE PRO')
@section('page-title', 'Payments')

@section('content')
<div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-700 mb-6">
    <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-center justify-between">
        <div>
            <p class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ number_format($totalCollected, 0) }} RWF</p>
            <p class="text-xs text-gray-500">Total Collected (filtered)</p>
        </div>
        <a href="{{ route('payments.create') }}" class="flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-emerald-600 to-teal-600 text-white rounded-xl text-sm font-medium hover:from-emerald-700 hover:to-teal-700 transition-all shadow-lg shadow-emerald-600/20">
            <i class="fas fa-plus"></i> Record Payment
        </a>
    </div>
    <form method="GET" class="flex flex-wrap gap-3 mt-4">
        <div class="relative flex-1 min-w-[200px]">
            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by receipt or student..." class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
        </div>
        <select name="method" class="px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
            <option value="">All Methods</option>
            @foreach($methods as $method)
                <option value="{{ $method }}" {{ request('method') == $method ? 'selected' : '' }}>{{ $method }}</option>
            @endforeach
        </select>
        <input type="date" name="date_from" value="{{ request('date_from') }}" class="px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 text-sm focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="From">
        <input type="date" name="date_to" value="{{ request('date_to') }}" class="px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 text-sm focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="To">
        <button type="submit" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl text-sm font-medium hover:bg-indigo-700 transition-colors">Filter</button>
        <a href="{{ route('payments.index') }}" class="px-5 py-2.5 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-xl text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">Reset</a>
    </form>
</div>

<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 dark:bg-gray-900/50 text-left">
                    <th class="px-6 py-4 font-semibold text-gray-600 dark:text-gray-400 text-xs uppercase">Receipt #</th>
                    <th class="px-6 py-4 font-semibold text-gray-600 dark:text-gray-400 text-xs uppercase">Student</th>
                    <th class="px-6 py-4 font-semibold text-gray-600 dark:text-gray-400 text-xs uppercase">Fee Type</th>
                    <th class="px-6 py-4 font-semibold text-gray-600 dark:text-gray-400 text-xs uppercase">Amount</th>
                    <th class="px-6 py-4 font-semibold text-gray-600 dark:text-gray-400 text-xs uppercase">Method</th>
                    <th class="px-6 py-4 font-semibold text-gray-600 dark:text-gray-400 text-xs uppercase">Date</th>
                    <th class="px-6 py-4 font-semibold text-gray-600 dark:text-gray-400 text-xs uppercase">Recorded By</th>
                    <th class="px-6 py-4 font-semibold text-gray-600 dark:text-gray-400 text-xs uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                @forelse($payments as $payment)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                        <td class="px-6 py-4 font-mono text-xs font-medium text-indigo-600 dark:text-indigo-400">{{ $payment->receipt_number }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-100 to-purple-100 dark:from-indigo-900/30 dark:to-purple-900/30 flex items-center justify-center text-xs font-bold text-indigo-600">{{ substr($payment->student->name ?? '?', 0, 2) }}</div>
                                <span class="font-medium text-gray-900 dark:text-white">{{ $payment->student->name ?? 'Deleted' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-500">{{ $payment->fee?->category?->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 font-semibold text-emerald-600 dark:text-emerald-400">{{ number_format($payment->amount_paid, 0) }} RWF</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 text-xs font-medium rounded-full {{ $payment->payment_method == 'Cash' ? 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400' : ($payment->payment_method == 'Mobile Money' ? 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400' : 'bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-400') }}">
                                {{ $payment->payment_method }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-500">{{ $payment->payment_date->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-gray-500 text-xs">{{ $payment->recorder->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('payments.receipt', $payment) }}" class="w-8 h-8 rounded-lg bg-indigo-50 dark:bg-indigo-900/20 flex items-center justify-center text-indigo-600 dark:text-indigo-400 hover:bg-indigo-100 transition-colors" title="Download Receipt"><i class="fas fa-download text-xs"></i></a>
                                <a href="{{ route('payments.verify', ['receipt' => $payment->receipt_number]) }}" class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-900/20 flex items-center justify-center text-emerald-600 dark:text-emerald-400 hover:bg-emerald-100 transition-colors" title="Verify"><i class="fas fa-qrcode text-xs"></i></a>
                                <form method="POST" action="{{ route('payments.destroy', $payment) }}" onsubmit="return confirm('Delete this payment?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="w-8 h-8 rounded-lg bg-red-50 dark:bg-red-900/20 flex items-center justify-center text-red-600 dark:text-red-400 hover:bg-red-100 transition-colors" title="Delete"><i class="fas fa-trash text-xs"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-6 py-12 text-center text-gray-500">
                        <i class="fas fa-receipt text-4xl mb-3 text-gray-300 dark:text-gray-600"></i>
                        <p class="font-medium">No payments recorded</p>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700">{{ $payments->links() }}</div>
</div>
@endsection
