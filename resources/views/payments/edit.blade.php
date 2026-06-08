@extends('layouts.admin')

@section('title', 'Edit Payment - SMARTFEE PRO')
@section('page_title', 'Edit Payment')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                <i class="fas fa-edit text-amber-500"></i>
                Edit Payment - #{{ $payment->receipt_number }}
            </h3>
        </div>
        <div class="p-6">
            <form action="{{ route('payments.update', $payment) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="student_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Student</label>
                        <select name="student_id" id="student_id" required class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ $payment->student_id == $student->id ? 'selected' : '' }}>
                                    {{ $student->name }} ({{ $student->class }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="fee_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Fee Type</label>
                        <select name="fee_id" id="fee_id" required class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
                            @foreach($fees as $fee)
                                <option value="{{ $fee->id }}" {{ $payment->fee_id == $fee->id ? 'selected' : '' }}>
                                    {{ $fee->fee_type }} - {{ number_format($fee->amount, 0) }} RWF ({{ $fee->class }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="amount_paid" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Amount (RWF)</label>
                        <input type="number" name="amount_paid" id="amount_paid" value="{{ $payment->amount_paid }}" step="0.01" min="0.01" required class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="payment_method" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Payment Method</label>
                        <select name="payment_method" id="payment_method" required class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
                            @foreach($methods as $method)
                                <option value="{{ $method }}" {{ $payment->payment_method == $method ? 'selected' : '' }}>{{ $method }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="reference_number" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Reference Number</label>
                        <input type="text" name="reference_number" id="reference_number" value="{{ $payment->reference_number }}" class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="payment_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Payment Date</label>
                        <input type="date" name="payment_date" id="payment_date" value="{{ $payment->payment_date->format('Y-m-d') }}" required class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes</label>
                    <textarea name="notes" id="notes" rows="3" class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:border-indigo-500 focus:ring-indigo-500">{{ $payment->notes }}</textarea>
                </div>
                <div class="flex justify-end gap-3">
                    <a href="{{ route('payments.index') }}" class="px-6 py-3 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-xl font-medium hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">Cancel</a>
                    <button type="submit" class="px-6 py-3 bg-gradient-to-r from-indigo-600 to-indigo-500 text-white rounded-xl font-semibold hover:from-indigo-700 hover:to-indigo-600 transition-all duration-200 shadow-lg shadow-indigo-200 dark:shadow-indigo-900/30">
                        <i class="fas fa-save mr-2"></i>Update Payment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
