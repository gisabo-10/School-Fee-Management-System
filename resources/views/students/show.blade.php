@extends('layouts.admin')
@section('title', "{$student->name} - SMARTFEE PRO")
@section('page-title', 'Student Profile')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Profile Card -->
    <div class="lg:col-span-1">
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="text-center">
                <div class="w-24 h-24 rounded-full bg-gradient-to-br from-indigo-100 to-purple-100 dark:from-indigo-900/30 dark:to-purple-900/30 flex items-center justify-center text-3xl font-bold text-indigo-600 dark:text-indigo-400 mx-auto overflow-hidden ring-4 ring-indigo-100 dark:ring-indigo-900/50">
                    @if($student->photo)
                        <img src="{{ asset('storage/'.$student->photo) }}" alt="" class="w-full h-full object-cover">
                    @else
                        {{ substr($student->name, 0, 2) }}
                    @endif
                </div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mt-4">{{ $student->name }}</h2>
                <p class="text-sm text-gray-500">{{ $student->registration_number }}</p>
                <span class="inline-block mt-2 px-3 py-1 text-xs font-medium rounded-full {{ $student->status === 'active' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400' : 'bg-gray-100 text-gray-700 dark:bg-gray-900/30 dark:text-gray-400' }}">{{ ucfirst($student->status) }}</span>
            </div>
            <div class="mt-6 space-y-4">
                <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-900/50">
                    <i class="fas fa-venus-mars text-indigo-500"></i>
                    <div><p class="text-xs text-gray-500">Gender</p><p class="text-sm font-medium">{{ ucfirst($student->gender) }}</p></div>
                </div>
                <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-900/50">
                    <i class="fas fa-school text-indigo-500"></i>
                    <div><p class="text-xs text-gray-500">Class</p><p class="text-sm font-medium">{{ $student->class }}</p></div>
                </div>
                <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-900/50">
                    <i class="fas fa-phone text-indigo-500"></i>
                    <div><p class="text-xs text-gray-500">Parent Contact</p><p class="text-sm font-medium">{{ $student->parent_phone ?? 'N/A' }}</p></div>
                </div>
                <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-900/50">
                    <i class="fas fa-envelope text-indigo-500"></i>
                    <div><p class="text-xs text-gray-500">Parent Email</p><p class="text-sm font-medium">{{ $student->parent_email ?? 'N/A' }}</p></div>
                </div>
                <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-900/50">
                    <i class="fas fa-calendar text-indigo-500"></i>
                    <div><p class="text-xs text-gray-500">Date of Birth</p><p class="text-sm font-medium">{{ $student->dob?->format('d M Y') ?? 'N/A' }}</p></div>
                </div>
            </div>
        </div>

        <!-- Payment Progress -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-700 mt-6">
            <h3 class="font-semibold text-gray-900 dark:text-white mb-4">Payment Progress</h3>
            <div class="relative w-32 h-32 mx-auto mb-4">
                <canvas id="progressCircle" data-percentage="{{ $student->payment_percentage }}"></canvas>
                <div class="absolute inset-0 flex items-center justify-center">
                    <span class="text-2xl font-bold {{ $student->payment_percentage >= 100 ? 'text-emerald-600 dark:text-emerald-400' : ($student->payment_percentage > 0 ? 'text-yellow-600 dark:text-yellow-400' : 'text-red-600 dark:text-red-400') }}">{{ $student->payment_percentage }}%</span>
                </div>
            </div>
            <div class="space-y-3">
                <div class="flex justify-between text-sm"><span class="text-gray-500">Total Fees</span><span class="font-medium">{{ number_format($student->total_fees, 0) }} RWF</span></div>
                <div class="flex justify-between text-sm"><span class="text-gray-500">Total Paid</span><span class="font-medium text-emerald-600">{{ number_format($student->total_paid, 0) }} RWF</span></div>
                <div class="flex justify-between text-sm"><span class="text-gray-500">Balance</span><span class="font-medium {{ $student->balance > 0 ? 'text-red-600' : 'text-emerald-600' }}">{{ number_format($student->balance, 0) }} RWF</span></div>
            </div>
        </div>
    </div>

    <!-- Payment History -->
    <div class="lg:col-span-2">
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white">Payment History</h3>
                    <p class="text-xs text-gray-500">All recorded payments</p>
                </div>
                <a href="{{ route('payments.create', ['student_id' => $student->id]) }}" class="px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl text-sm font-medium hover:from-indigo-700 hover:to-purple-700 transition-all shadow-lg shadow-indigo-600/20">
                    <i class="fas fa-plus mr-1"></i> Record Payment
                </a>
            </div>

            @if($student->payments->count() > 0)
                <div class="space-y-4">
                    @foreach($student->payments->sortByDesc('payment_date') as $payment)
                        <div class="flex items-center gap-4 p-4 rounded-xl bg-gray-50 dark:bg-gray-900/50 hover:bg-gray-100 dark:hover:bg-gray-900/80 transition-colors">
                            <div class="w-10 h-10 rounded-xl bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                                <i class="fas fa-check text-emerald-600 dark:text-emerald-400"></i>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-medium text-gray-900 dark:text-white">{{ number_format($payment->amount_paid, 0) }} RWF</p>
                                    <span class="text-xs text-gray-400">{{ $payment->payment_date->format('d M Y') }}</span>
                                </div>
                                <div class="flex items-center gap-3 mt-1">
                                    <span class="text-xs text-gray-500">{{ $payment->payment_method }}</span>
                                    <span class="text-xs text-gray-400">·</span>
                                    <span class="text-xs text-gray-500 font-mono">{{ $payment->receipt_number }}</span>
                                    <span class="text-xs text-gray-400">·</span>
                                    <span class="text-xs text-gray-500">{{ $payment->fee?->category?->name ?? 'N/A' }}</span>
                                </div>
                            </div>
                            <a href="{{ route('payments.receipt', $payment) }}" class="px-3 py-1.5 text-xs font-medium bg-indigo-50 dark:bg-indigo-900/20 text-indigo-600 dark:text-indigo-400 rounded-lg hover:bg-indigo-100 dark:hover:bg-indigo-900/40 transition-colors">
                                <i class="fas fa-download mr-1"></i> Receipt
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <i class="fas fa-receipt text-4xl text-gray-300 dark:text-gray-600 mb-3"></i>
                    <p class="text-gray-500 font-medium">No payments recorded</p>
                    <p class="text-sm text-gray-400 mt-1">Record the first payment for this student.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const canvas = document.getElementById('progressCircle');
    if (canvas) {
        const percentage = canvas.dataset.percentage;
        new Chart(canvas, {
            type: 'doughnut',
            data: {
                labels: ['Paid', 'Remaining'],
                datasets: [{
                    data: [percentage, 100 - percentage],
                    backgroundColor: [
                        percentage >= 100 ? '#10b981' : (percentage > 0 ? '#f59e0b' : '#ef4444'),
                        '#e5e7eb'
                    ],
                    borderWidth: 0,
                }]
            },
            options: {
                cutout: '80%',
                responsive: true,
                maintainAspectRatio: true,
                plugins: { legend: { display: false }, tooltip: { enabled: false } }
            }
        });
    }
});
</script>
@endpush
