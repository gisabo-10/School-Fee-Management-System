@extends('layouts.admin')
@section('title', 'Record Payment - SMARTFEE PRO')
@section('page-title', 'Record Payment')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="flex items-center gap-4 mb-8">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-100 to-teal-100 dark:from-emerald-900/30 dark:to-teal-900/30 flex items-center justify-center">
                <i class="fas fa-credit-card text-2xl text-emerald-600 dark:text-emerald-400"></i>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">Record a Payment</h2>
                <p class="text-sm text-gray-500">Enter payment details for a student</p>
            </div>
        </div>

        <form method="POST" action="{{ route('payments.store') }}" class="space-y-5">
            @csrf
            <input type="hidden" name="student_id" id="student_id" value="{{ request('student_id') }}">

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Student</label>
                <select name="student_id" id="student_select" required class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option value="">Select a student...</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}" {{ request('student_id') == $student->id ? 'selected' : '' }} data-balance="{{ $student->balance }}">
                            {{ $student->registration_number }} - {{ $student->name }} (Class: {{ $student->class }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="p-4 bg-indigo-50 dark:bg-indigo-900/10 rounded-xl">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600 dark:text-gray-400">Current Balance:</span>
                    <span id="display_balance" class="font-semibold text-indigo-600 dark:text-indigo-400">Select a student</span>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Fee Type</label>
                <select name="fee_id" required class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option value="">Select fee type...</option>
                    @foreach($fees as $fee)
                        <option value="{{ $fee->id }}">{{ $fee->category->name ?? $fee->fee_type }} - {{ number_format($fee->amount, 0) }} RWF ({{ $fee->class }})</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Amount Paid (RWF)</label>
                    <input type="number" name="amount_paid" step="0.01" min="0.01" required class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 text-sm focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="0.00">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Payment Method</label>
                    <select name="payment_method" required class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                        @foreach($methods as $method)
                            <option value="{{ $method }}">{{ $method }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Payment Date</label>
                    <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" required class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Reference Number</label>
                    <input type="text" name="reference_number" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 text-sm focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="Optional">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes</label>
                    <textarea name="notes" rows="2" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 text-sm focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="Optional notes..."></textarea>
                </div>
            </div>

            <div class="flex items-center gap-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-emerald-600 to-teal-600 text-white rounded-xl font-medium hover:from-emerald-700 hover:to-teal-700 transition-all shadow-lg shadow-emerald-600/20">
                    <i class="fas fa-check-circle mr-2"></i> Record Payment
                </button>
                <a href="{{ route('payments.index') }}" class="px-6 py-3 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-xl font-medium hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">Cancel</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('student_select').addEventListener('change', function() {
    const selected = this.options[this.selectedIndex];
    const balance = selected.dataset.balance;
    document.getElementById('display_balance').textContent = balance ? parseFloat(balance).toLocaleString() + ' RWF' : 'Select a student';
});
document.addEventListener('DOMContentLoaded', function() {
    const event = new Event('change');
    document.getElementById('student_select').dispatchEvent(event);
});
</script>
@endpush
@endsection
