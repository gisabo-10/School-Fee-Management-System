@extends('layouts.admin')
@section('title', 'Student Balance Report - SMARTFEE PRO')
@section('page-title', 'Student Balance Report')

@section('content')
<div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-700 mb-6">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
        <div class="flex gap-6">
            <div><p class="text-2xl font-bold text-indigo-600">{{ number_format($totalFees, 0) }} RWF</p><p class="text-xs text-gray-500">Total Fees</p></div>
            <div><p class="text-2xl font-bold text-emerald-600">{{ number_format($totalPaid, 0) }} RWF</p><p class="text-xs text-gray-500">Total Paid</p></div>
            <div><p class="text-2xl font-bold text-red-600">{{ number_format($totalBalance, 0) }} RWF</p><p class="text-xs text-gray-500">Total Balance</p></div>
        </div>
        <a href="{{ route('reports.students.pdf', request()->query()) }}" class="px-5 py-2.5 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-xl text-sm font-medium hover:from-red-700 hover:to-red-800 transition-all shadow-lg shadow-red-600/20">
            <i class="fas fa-file-pdf mr-1"></i> Export PDF
        </a>
    </div>
    <form method="GET" class="flex flex-wrap gap-3">
        <select name="class" class="px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
            <option value="">All Classes</option>
            @foreach(['S1','S2','S3','S4','S5','S6'] as $class)
                <option value="{{ $class }}" {{ request('class') == $class ? 'selected' : '' }}>{{ $class }}</option>
            @endforeach
        </select>
        <select name="status_filter" class="px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
            <option value="">All Status</option>
            <option value="fully_paid" {{ request('status_filter') == 'fully_paid' ? 'selected' : '' }}>Fully Paid</option>
            <option value="partial" {{ request('status_filter') == 'partial' ? 'selected' : '' }}>Partial</option>
            <option value="unpaid" {{ request('status_filter') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
        </select>
        <button type="submit" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl text-sm font-medium hover:bg-indigo-700 transition-colors">Filter</button>
        <a href="{{ route('reports.students') }}" class="px-5 py-2.5 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-xl text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">Reset</a>
    </form>
</div>

<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 dark:bg-gray-900/50 text-left">
                    <th class="px-6 py-4 font-semibold text-gray-600 text-xs uppercase">Student</th>
                    <th class="px-6 py-4 font-semibold text-gray-600 text-xs uppercase">Class</th>
                    <th class="px-6 py-4 font-semibold text-gray-600 text-xs uppercase">Total Fees</th>
                    <th class="px-6 py-4 font-semibold text-gray-600 text-xs uppercase">Total Paid</th>
                    <th class="px-6 py-4 font-semibold text-gray-600 text-xs uppercase">Balance</th>
                    <th class="px-6 py-4 font-semibold text-gray-600 text-xs uppercase">Progress</th>
                    <th class="px-6 py-4 font-semibold text-gray-600 text-xs uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                @forelse($students as $student)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30">
                        <td class="px-6 py-4 font-medium"><a href="{{ route('students.show', $student) }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">{{ $student->name }}</a></td>
                        <td class="px-6 py-4"><span class="px-2.5 py-1 text-xs font-medium rounded-full bg-indigo-100 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-400">{{ $student->class }}</span></td>
                        <td class="px-6 py-4 font-medium">{{ number_format($student->total_fees, 0) }} RWF</td>
                        <td class="px-6 py-4 text-emerald-600 dark:text-emerald-400 font-medium">{{ number_format($student->total_paid, 0) }} RWF</td>
                        <td class="px-6 py-4 {{ $student->balance > 0 ? 'text-red-600 dark:text-red-400' : 'text-emerald-600 dark:text-emerald-400' }} font-semibold">{{ number_format($student->balance, 0) }} RWF</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="w-20 h-2 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full {{ $student->payment_percentage >= 100 ? 'bg-emerald-500' : ($student->payment_percentage > 0 ? 'bg-yellow-500' : 'bg-red-500') }}" style="width: {{ $student->payment_percentage }}%"></div>
                                </div>
                                <span class="text-xs font-medium">{{ $student->payment_percentage }}%</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">{!! paymentStatusBadge($student->payment_status) !!}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-12 text-center text-gray-500">No students found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
