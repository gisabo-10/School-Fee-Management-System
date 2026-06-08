@extends('layouts.admin')
@section('title', 'Dashboard - SMARTFEE PRO')
@section('page-title', 'Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="stat-card bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-700 animate-fade-in" style="animation-delay: 0.1s">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-xl bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center">
                <i class="fas fa-user-graduate text-indigo-600 dark:text-indigo-400 text-xl"></i>
            </div>
            <span class="text-xs font-medium text-emerald-600 bg-emerald-100 dark:bg-emerald-900/30 dark:text-emerald-400 px-2 py-1 rounded-full">Active</span>
        </div>
        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-1">{{ $stats['totalStudents'] }}</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400">Total Students</p>
        <div class="mt-3 h-1.5 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
            <div class="h-full bg-gradient-to-r from-indigo-500 to-purple-500 rounded-full" style="width: {{ min(100, ($stats['totalStudents'] / 200) * 100) }}%"></div>
        </div>
    </div>

    <div class="stat-card bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-700 animate-fade-in" style="animation-delay: 0.2s">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                <i class="fas fa-money-bill-wave text-emerald-600 dark:text-emerald-400 text-xl"></i>
            </div>
            <span class="text-xs font-medium {{ $stats['revenueGrowth'] >= 0 ? 'text-emerald-600 bg-emerald-100 dark:bg-emerald-900/30 dark:text-emerald-400' : 'text-red-600 bg-red-100 dark:bg-red-900/30 dark:text-red-400' }} px-2 py-1 rounded-full">
                <i class="fas fa-{{ $stats['revenueGrowth'] >= 0 ? 'arrow-up' : 'arrow-down' }} mr-1"></i>{{ abs($stats['revenueGrowth']) }}%
            </span>
        </div>
        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-1">{{ number_format($stats['totalCollected'], 0) }} RWF</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400">Total Collected</p>
        <div class="mt-3 text-xs text-gray-400">
            <span class="text-emerald-600 dark:text-emerald-400 font-medium">{{ number_format($stats['thisMonth'], 0) }} RWF</span> this month
        </div>
    </div>

    <div class="stat-card bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-700 animate-fade-in" style="animation-delay: 0.3s">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-xl bg-yellow-100 dark:bg-yellow-900/30 flex items-center justify-center">
                <i class="fas fa-clock text-yellow-600 dark:text-yellow-400 text-xl"></i>
            </div>
            <span class="text-xs font-medium text-yellow-600 bg-yellow-100 dark:bg-yellow-900/30 dark:text-yellow-400 px-2 py-1 rounded-full">Pending</span>
        </div>
        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-1">{{ number_format($stats['pendingBalances'], 0) }} RWF</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400">Pending Balances</p>
        <div class="mt-3 h-1.5 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
            <div class="h-full bg-gradient-to-r from-yellow-400 to-orange-500 rounded-full" style="width: {{ $stats['totalFees'] > 0 ? ($stats['pendingBalances'] / $stats['totalFees']) * 100 : 0 }}%"></div>
        </div>
    </div>

    <div class="stat-card bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-700 animate-fade-in" style="animation-delay: 0.4s">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-xl bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center">
                <i class="fas fa-receipt text-purple-600 dark:text-purple-400 text-xl"></i>
            </div>
            <span class="text-xs font-medium text-purple-600 bg-purple-100 dark:bg-purple-900/30 dark:text-purple-400 px-2 py-1 rounded-full">{{ $stats['totalPayments'] }}</span>
        </div>
        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-1">{{ $stats['totalPayments'] }}</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400">Total Transactions</p>
        <div class="mt-3 text-xs text-gray-400">Revenue this month</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Chart - Monthly Revenue -->
    <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="font-semibold text-gray-900 dark:text-white">Revenue Overview</h3>
                <p class="text-sm text-gray-500">Monthly collection trends</p>
            </div>
            <div class="flex gap-2">
                <span class="flex items-center gap-1 text-xs text-gray-500"><span class="w-3 h-3 rounded-full bg-indigo-500"></span> Income</span>
                <span class="flex items-center gap-1 text-xs text-gray-500"><span class="w-3 h-3 rounded-full bg-emerald-400"></span> Students</span>
            </div>
        </div>
        <canvas id="revenueChart" height="250"></canvas>
    </div>

    <!-- AI Insights -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                <i class="fas fa-brain text-white text-lg"></i>
            </div>
            <div>
                <h3 class="font-semibold text-gray-900 dark:text-white">AI Insights</h3>
                <p class="text-xs text-gray-500">Smart financial analysis</p>
            </div>
        </div>
        <div class="space-y-4">
            @forelse($insights as $insight)
                <div class="p-3 rounded-xl bg-gradient-to-r from-indigo-50 to-purple-50 dark:from-indigo-900/10 dark:to-purple-900/10 border border-indigo-100 dark:border-indigo-800/30 animate-fade-in">
                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center shrink-0 mt-0.5">
                            <i class="fas fa-lightbulb text-indigo-600 dark:text-indigo-400 text-xs"></i>
                        </div>
                        <p class="text-sm text-gray-700 dark:text-gray-300">{{ $insight }}</p>
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-500 text-center py-8">No insights available yet. Add more data to see analysis.</p>
            @endforelse
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Class Performance Leaderboard -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="font-semibold text-gray-900 dark:text-white">Class Performance</h3>
                <p class="text-xs text-gray-500">Payment collection rates</p>
            </div>
            <i class="fas fa-trophy text-yellow-500 text-xl"></i>
        </div>
        <div class="space-y-3">
            @foreach($topClasses as $index => $class)
                <div class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center text-sm font-bold
                        {{ $index == 0 ? 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400' :
                           ($index == 1 ? 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300' :
                           ($index == 2 ? 'bg-orange-100 text-orange-700 dark:bg-orange-900/30 dark:text-orange-400' :
                           'bg-indigo-50 text-indigo-600 dark:bg-indigo-900/20 dark:text-indigo-400')) }}">
                        {{ $index + 1 }}
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-sm font-medium text-gray-800 dark:text-white">{{ $class['name'] }}</span>
                            <span class="text-xs font-semibold {{ $class['percentage'] >= 80 ? 'text-emerald-600' : ($class['percentage'] >= 50 ? 'text-yellow-600' : 'text-red-600') }}">
                                {{ $class['percentage'] }}%
                            </span>
                        </div>
                        <div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-700
                                {{ $class['percentage'] >= 80 ? 'bg-gradient-to-r from-emerald-400 to-emerald-600' :
                                   ($class['percentage'] >= 50 ? 'bg-gradient-to-r from-yellow-400 to-orange-500' :
                                   'bg-gradient-to-r from-red-400 to-red-600') }}"
                                style="width: {{ $class['percentage'] }}%">
                            </div>
                        </div>
                        <p class="text-[10px] text-gray-400 mt-1">{{ $class['student_count'] }} students · {{ number_format($class['total_paid'], 0) }} / {{ number_format($class['total_fees'], 0) }} RWF</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Payment Methods Chart -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="font-semibold text-gray-900 dark:text-white">Payment Methods</h3>
                <p class="text-xs text-gray-500">Distribution by method</p>
            </div>
        </div>
        <canvas id="paymentMethodsChart" height="250"></canvas>
    </div>

    <!-- Recent Payments -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="font-semibold text-gray-900 dark:text-white">Recent Payments</h3>
                <p class="text-xs text-gray-500">Latest transactions</p>
            </div>
            <a href="{{ route('payments.index') }}" class="text-xs text-indigo-600 dark:text-indigo-400 hover:underline">View all</a>
        </div>
        <div class="space-y-3">
            @forelse($recentPayments as $payment)
                <div class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-100 to-purple-100 dark:from-indigo-900/30 dark:to-purple-900/30 flex items-center justify-center text-xs font-bold text-indigo-600 dark:text-indigo-400">
                        {{ substr($payment->student->name ?? 'N/A', 0, 2) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-800 dark:text-white truncate">{{ $payment->student->name ?? 'Deleted Student' }}</p>
                        <p class="text-[10px] text-gray-400">{{ $payment->payment_method }} · {{ $payment->payment_date->format('d M Y') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-semibold text-emerald-600 dark:text-emerald-400">{{ number_format($payment->amount_paid, 0) }}</p>
                        <p class="text-[10px] text-gray-400">RWF</p>
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-500 text-center py-8">No payments recorded yet.</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Pending Balances Table -->
<div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h3 class="font-semibold text-gray-900 dark:text-white">Top Outstanding Balances</h3>
            <p class="text-xs text-gray-500">Students with highest pending fees</p>
        </div>
        <a href="{{ route('reports.students') }}" class="text-xs text-indigo-600 dark:text-indigo-400 hover:underline">View report</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs text-gray-500 uppercase tracking-wider">
                    <th class="pb-3 font-medium">Student</th>
                    <th class="pb-3 font-medium">Class</th>
                    <th class="pb-3 font-medium">Total Fees</th>
                    <th class="pb-3 font-medium">Paid</th>
                    <th class="pb-3 font-medium">Balance</th>
                    <th class="pb-3 font-medium">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                @forelse($pendingBalances as $student)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                        <td class="py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-100 to-purple-100 dark:from-indigo-900/30 dark:to-purple-900/30 flex items-center justify-center text-xs font-bold text-indigo-600 dark:text-indigo-400">
                                    {{ substr($student->name, 0, 2) }}
                                </div>
                                <span class="font-medium text-gray-800 dark:text-white">{{ $student->name }}</span>
                            </div>
                        </td>
                        <td class="py-3 text-gray-500">{{ $student->class }}</td>
                        <td class="py-3 font-medium">{{ number_format($student->total_fees, 0) }}</td>
                        <td class="py-3 text-emerald-600 dark:text-emerald-400">{{ number_format($student->total_paid, 0) }}</td>
                        <td class="py-3 text-red-600 dark:text-red-400 font-medium">{{ number_format($student->balance, 0) }}</td>
                        <td class="py-3">{!! $student->payment_status_badge !!}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-8 text-center text-gray-500">No outstanding balances</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($charts['monthly']['labels']) !!},
            datasets: [{
                label: 'Income',
                data: {!! json_encode($charts['monthly']['income']) !!},
                borderColor: '#6366f1',
                backgroundColor: 'rgba(99, 102, 241, 0.1)',
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#6366f1',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4,
            }, {
                label: 'Students',
                data: {!! json_encode($charts['monthly']['students']) !!},
                borderColor: '#34d399',
                backgroundColor: 'rgba(52, 211, 153, 0.1)',
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#34d399',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.05)' },
                    ticks: { callback: value => value.toLocaleString() }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });

    // Payment Methods Chart
    const methodsCtx = document.getElementById('paymentMethodsChart').getContext('2d');
    new Chart(methodsCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($charts['methods']['labels']) !!},
            datasets: [{
                data: {!! json_encode($charts['methods']['values']) !!},
                backgroundColor: ['#6366f1', '#34d399', '#f59e0b'],
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { padding: 15, usePointStyle: true, font: { size: 11 } }
                }
            },
            cutout: '70%',
        }
    });
});
</script>
@endpush
