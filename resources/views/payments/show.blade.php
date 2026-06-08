@extends('layouts.admin')

@section('title', 'Payment Details - SMARTFEE PRO')
@section('page_title', 'Payment Details')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                <i class="fas fa-receipt text-indigo-500"></i>
                Receipt #{{ $payment->receipt_number }}
            </h3>
            <div class="flex gap-2">
                <a href="{{ route('payments.receipt', $payment) }}" class="px-4 py-2 bg-indigo-600 text-white rounded-xl text-sm font-medium hover:bg-indigo-700 transition-colors">
                    <i class="fas fa-download mr-1"></i>Download PDF
                </a>
                <a href="{{ route('payments.edit', $payment) }}" class="px-4 py-2 bg-amber-500 text-white rounded-xl text-sm font-medium hover:bg-amber-600 transition-colors">
                    <i class="fas fa-edit mr-1"></i>Edit
                </a>
            </div>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-4">Student Information</h4>
                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-sm font-bold">
                                {{ substr($payment->student->name ?? 'N/A', 0, 2) }}
                            </div>
                            <div>
                                <p class="font-medium text-gray-900 dark:text-white">{{ $payment->student->name ?? 'Deleted Student' }}</p>
                                <p class="text-xs text-gray-500">{{ $payment->student->registration_number ?? 'N/A' }} · {{ $payment->student->class ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-4">Payment Details</h4>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Amount Paid</span>
                            <span class="font-semibold text-emerald-600 dark:text-emerald-400">{{ number_format($payment->amount_paid, 0) }} RWF</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Method</span>
                            <span class="font-medium">{{ $payment->payment_method }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Date</span>
                            <span class="font-medium">{{ $payment->payment_date->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Reference</span>
                            <span class="font-medium">{{ $payment->reference_number ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-700/50">
                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Balance Before</p>
                        <p class="text-lg font-bold text-gray-900 dark:text-white">{{ number_format($payment->balance_before ?? 0, 0) }} RWF</p>
                    </div>
                    <div class="p-4 rounded-xl bg-emerald-50 dark:bg-emerald-900/20">
                        <p class="text-xs text-emerald-600 dark:text-emerald-400 mb-1">Amount Paid</p>
                        <p class="text-lg font-bold text-emerald-600 dark:text-emerald-400">{{ number_format($payment->amount_paid, 0) }} RWF</p>
                    </div>
                    <div class="p-4 rounded-xl bg-red-50 dark:bg-red-900/20">
                        <p class="text-xs text-red-600 dark:text-red-400 mb-1">Balance After</p>
                        <p class="text-lg font-bold text-red-600 dark:text-red-400">{{ number_format($payment->balance_after ?? 0, 0) }} RWF</p>
                    </div>
                </div>
            </div>

            @if($payment->notes)
            <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Notes</h4>
                <p class="text-sm text-gray-700 dark:text-gray-300">{{ $payment->notes }}</p>
            </div>
            @endif

            <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                <p class="text-xs text-gray-400">
                    Recorded by {{ $payment->recorder->name ?? 'System' }} on {{ $payment->created_at->format('d M Y H:i') }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
