@extends('layouts.admin')
@section('title', 'Verify Receipt - SMARTFEE PRO')
@section('page-title', 'Verify Receipt')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 shadow-sm border border-gray-200 dark:border-gray-700 mb-6">
        <div class="text-center mb-6">
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-100 to-purple-100 dark:from-indigo-900/30 dark:to-purple-900/30 flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-qrcode text-3xl text-indigo-600 dark:text-indigo-400"></i>
            </div>
            <h2 class="text-xl font-bold text-gray-900 dark:text-white">Receipt Verification</h2>
            <p class="text-sm text-gray-500 mt-1">Enter a receipt number to verify payment authenticity</p>
        </div>

        <form method="GET" action="{{ route('payments.verify') }}" class="flex gap-3">
            <input type="text" name="receipt" value="{{ request('receipt') }}" required placeholder="Enter receipt number (e.g., RCP2025000001)" class="flex-1 px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
            <button type="submit" class="px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl font-medium hover:from-indigo-700 hover:to-purple-700 transition-all shadow-lg shadow-indigo-600/20">
                <i class="fas fa-search mr-1"></i> Verify
            </button>
        </form>
    </div>

    @if(isset($error))
        <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-2xl p-8 text-center">
            <i class="fas fa-times-circle text-5xl text-red-400 mb-4"></i>
            <h3 class="text-lg font-bold text-red-700 dark:text-red-400">Receipt Not Found</h3>
            <p class="text-sm text-red-600 dark:text-red-300 mt-2">{{ $error }}</p>
        </div>
    @endif

    @if(isset($payment))
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="text-center mb-6">
                <div class="w-16 h-16 rounded-full bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-check-circle text-3xl text-emerald-600 dark:text-emerald-400"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white">✓ Verified Payment</h3>
                <p class="text-sm text-emerald-600 dark:text-emerald-400 font-medium">This receipt is authentic</p>
            </div>

            <div class="space-y-4 p-6 bg-gray-50 dark:bg-gray-900/50 rounded-xl">
                <div class="flex justify-between"><span class="text-sm text-gray-500">Receipt Number</span><span class="text-sm font-mono font-bold text-indigo-600 dark:text-indigo-400">{{ $payment->receipt_number }}</span></div>
                <div class="flex justify-between"><span class="text-sm text-gray-500">Student Name</span><span class="text-sm font-medium">{{ $payment->student->name }}</span></div>
                <div class="flex justify-between"><span class="text-sm text-gray-500">Class</span><span class="text-sm">{{ $payment->student->class }}</span></div>
                <div class="flex justify-between"><span class="text-sm text-gray-500">Fee Type</span><span class="text-sm">{{ $payment->fee?->category?->name ?? 'N/A' }}</span></div>
                <div class="flex justify-between"><span class="text-sm text-gray-500">Amount Paid</span><span class="text-sm font-bold text-emerald-600">{{ number_format($payment->amount_paid, 0) }} RWF</span></div>
                <div class="flex justify-between"><span class="text-sm text-gray-500">Payment Method</span><span class="text-sm">{{ $payment->payment_method }}</span></div>
                <div class="flex justify-between"><span class="text-sm text-gray-500">Payment Date</span><span class="text-sm">{{ $payment->payment_date->format('d M Y') }}</span></div>
                <div class="flex justify-between"><span class="text-sm text-gray-500">Recorded By</span><span class="text-sm">{{ $payment->recorder->name ?? 'N/A' }}</span></div>
            </div>

            <div class="mt-6 text-center">
                <a href="{{ route('payments.receipt', $payment) }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl font-medium hover:from-indigo-700 hover:to-purple-700 transition-all shadow-lg shadow-indigo-600/20">
                    <i class="fas fa-download"></i> Download Receipt PDF
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
