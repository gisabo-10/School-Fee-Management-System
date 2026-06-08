@foreach($students as $student)
<tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
    <td class="px-6 py-4">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-xs font-bold shrink-0">
                {{ substr($student->name, 0, 2) }}
            </div>
            <div>
                <span class="font-medium text-gray-900 dark:text-white">{{ $student->name }}</span>
                <p class="text-xs text-gray-500">{{ $student->registration_number }}</p>
            </div>
        </div>
    </td>
    <td class="px-6 py-4 text-gray-500">{{ $student->class }}</td>
    <td class="px-6 py-4">
        <span class="px-3 py-1 rounded-full text-xs font-medium
            @if($student->gender === 'male') bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400
            @else bg-pink-100 text-pink-700 dark:bg-pink-900/30 dark:text-pink-400
            @endif">
            {{ ucfirst($student->gender) }}
        </span>
    </td>
    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ number_format($student->total_fees, 0) }}</td>
    <td class="px-6 py-4 text-emerald-600 dark:text-emerald-400 font-medium">{{ number_format($student->total_paid, 0) }}</td>
    <td class="px-6 py-4">
        <div class="flex items-center gap-2">
            <div class="flex-1 h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden max-w-[80px]">
                <div class="h-full rounded-full transition-all duration-500
                    @if($student->payment_percentage >= 80) bg-gradient-to-r from-emerald-400 to-emerald-600
                    @elseif($student->payment_percentage >= 50) bg-gradient-to-r from-yellow-400 to-orange-500
                    @else bg-gradient-to-r from-red-400 to-red-600
                    @endif"
                    style="width: {{ $student->payment_percentage }}%">
                </div>
            </div>
            <span class="text-xs font-medium {{ $student->payment_percentage >= 80 ? 'text-emerald-600' : ($student->payment_percentage >= 50 ? 'text-yellow-600' : 'text-red-600') }}">
                {{ $student->payment_percentage }}%
            </span>
        </div>
    </td>
    <td class="px-6 py-4">{!! $student->payment_status_badge !!}</td>
    <td class="px-6 py-4">
        <div class="flex gap-2">
            <a href="{{ route('students.show', $student) }}" class="text-xs px-3 py-1.5 bg-indigo-500 hover:bg-indigo-600 text-white rounded-lg transition-colors">
                <i class="fas fa-eye mr-1"></i>View
            </a>
            <a href="{{ route('payments.create') }}?student_id={{ $student->id }}" class="text-xs px-3 py-1.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg transition-colors">
                <i class="fas fa-money-bill mr-1"></i>Pay
            </a>
        </div>
    </td>
</tr>
@endforeach
