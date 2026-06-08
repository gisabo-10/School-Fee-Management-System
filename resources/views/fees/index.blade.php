@extends('layouts.admin')
@section('title', 'Fee Structure - SMARTFEE PRO')
@section('page-title', 'Fee Structure')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <div class="bg-white dark:bg-gray-800 rounded-xl p-5 shadow-sm border border-gray-200 dark:border-gray-700">
        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ number_format($totalFees, 0) }} RWF</p>
        <p class="text-xs text-gray-500">Total Active Fees</p>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-xl p-5 shadow-sm border border-gray-200 dark:border-gray-700">
        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $fees->total() }}</p>
        <p class="text-xs text-gray-500">Total Fee Items</p>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-xl p-5 shadow-sm border border-gray-200 dark:border-gray-700">
        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $categories->count() }}</p>
        <p class="text-xs text-gray-500">Fee Categories</p>
    </div>
</div>

<div class="flex flex-wrap gap-3 mb-6">
    <a href="{{ route('fees.create') }}" class="px-5 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl text-sm font-medium hover:from-indigo-700 hover:to-purple-700 transition-all shadow-lg shadow-indigo-600/20">
        <i class="fas fa-plus mr-1"></i> Add Fee
    </a>
    <a href="{{ route('fee-categories.index') }}" class="px-5 py-2.5 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 rounded-xl text-sm font-medium hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
        <i class="fas fa-tags mr-1"></i> Manage Categories
    </a>
</div>

<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 dark:bg-gray-900/50 text-left">
                    <th class="px-6 py-4 font-semibold text-gray-600 dark:text-gray-400 text-xs uppercase">Category</th>
                    <th class="px-6 py-4 font-semibold text-gray-600 dark:text-gray-400 text-xs uppercase">Class</th>
                    <th class="px-6 py-4 font-semibold text-gray-600 dark:text-gray-400 text-xs uppercase">Amount</th>
                    <th class="px-6 py-4 font-semibold text-gray-600 dark:text-gray-400 text-xs uppercase">Academic Year</th>
                    <th class="px-6 py-4 font-semibold text-gray-600 dark:text-gray-400 text-xs uppercase">Term</th>
                    <th class="px-6 py-4 font-semibold text-gray-600 dark:text-gray-400 text-xs uppercase">Due Date</th>
                    <th class="px-6 py-4 font-semibold text-gray-600 dark:text-gray-400 text-xs uppercase">Status</th>
                    <th class="px-6 py-4 font-semibold text-gray-600 dark:text-gray-400 text-xs uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                @forelse($fees as $fee)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $fee->category->name }}</td>
                        <td class="px-6 py-4"><span class="px-2.5 py-1 text-xs font-medium rounded-full bg-indigo-100 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-400">{{ $fee->class }}</span></td>
                        <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">{{ number_format($fee->amount, 0) }} RWF</td>
                        <td class="px-6 py-4 text-gray-500">{{ $fee->academic_year }}</td>
                        <td class="px-6 py-4 text-gray-500">{{ $fee->term ?? 'N/A' }}</td>
                        <td class="px-6 py-4 text-gray-500">{{ $fee->due_date?->format('d M Y') ?? 'N/A' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 text-xs font-medium rounded-full {{ $fee->is_active ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400' : 'bg-gray-100 text-gray-700 dark:bg-gray-900/30 dark:text-gray-400' }}">
                                {{ $fee->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('fees.edit', $fee) }}" class="w-8 h-8 rounded-lg bg-yellow-50 dark:bg-yellow-900/20 flex items-center justify-center text-yellow-600 dark:text-yellow-400 hover:bg-yellow-100 transition-colors"><i class="fas fa-edit text-xs"></i></a>
                                <form method="POST" action="{{ route('fees.destroy', $fee) }}" onsubmit="return confirm('Delete this fee structure?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="w-8 h-8 rounded-lg bg-red-50 dark:bg-red-900/20 flex items-center justify-center text-red-600 dark:text-red-400 hover:bg-red-100 transition-colors"><i class="fas fa-trash text-xs"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-6 py-12 text-center text-gray-500">
                        <i class="fas fa-coins text-4xl mb-3 text-gray-300 dark:text-gray-600"></i>
                        <p class="font-medium">No fee structures defined</p>
                        <p class="text-sm mt-1">Start by creating fee categories and assigning fees to classes.</p>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700">{{ $fees->links() }}</div>
</div>
@endsection
