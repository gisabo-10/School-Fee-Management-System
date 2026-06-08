<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Fee;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = $this->getStats();
        $charts = $this->getChartData();
        $insights = $this->getInsights();
        $recentPayments = Payment::with(['student', 'recorder'])
            ->latest()
            ->take(10)
            ->get();
        $topClasses = $this->getTopClasses();
        $pendingBalances = Student::with('payments')
            ->active()
            ->get()
            ->filter(fn($s) => $s->balance > 0)
            ->sortByDesc('balance')
            ->take(10);

        return view('dashboard', compact('stats', 'charts', 'insights', 'recentPayments', 'topClasses', 'pendingBalances'));
    }

    private function getStats(): array
    {
        $totalStudents = Student::active()->count();
        $totalCollected = Payment::sum('amount_paid');
        $activeStudents = Student::active()->get();
        $totalFees = $activeStudents->sum('total_fees');
        $pendingBalances = $activeStudents->sum('balance');
        $totalPayments = Payment::count();
        $thisMonth = Payment::whereMonth('payment_date', date('m'))
            ->whereYear('payment_date', date('Y'))
            ->sum('amount_paid');
        $lastMonth = Payment::whereMonth('payment_date', date('m') - 1)
            ->whereYear('payment_date', date('Y'))
            ->sum('amount_paid');
        $revenueGrowth = $lastMonth > 0 ? round((($thisMonth - $lastMonth) / $lastMonth) * 100, 1) : 0;

        return compact(
            'totalStudents', 'totalCollected', 'totalFees', 'pendingBalances',
            'totalPayments', 'thisMonth', 'revenueGrowth'
        );
    }

    private function getChartData(): array
    {
        $monthlyData = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = date('m', strtotime("-{$i} months"));
            $year = date('Y', strtotime("-{$i} months"));
            $monthlyData['labels'][] = date('M Y', strtotime("-{$i} months"));
            $monthlyData['income'][] = (float) Payment::whereMonth('payment_date', $month)
                ->whereYear('payment_date', $year)
                ->sum('amount_paid');
            $monthlyData['students'][] = Student::whereMonth('created_at', $month)
                ->whereYear('created_at', $year)
                ->count();
        }

        // Class-wise collection
        $classes = ['S1', 'S2', 'S3', 'S4', 'S5', 'S6'];
        $classData = [];
        foreach ($classes as $class) {
            $classData['labels'][] = $class;
            $studentsInClass = Student::active()->byClass($class)->pluck('id');
            $classData['collected'][] = (float) Payment::whereIn('student_id', $studentsInClass)->sum('amount_paid');
            $classData['count'][] = $studentsInClass->count();
        }

        // Payment methods
        $methods = ['Cash', 'Mobile Money', 'Bank'];
        $methodData = [];
        foreach ($methods as $method) {
            $methodData['labels'][] = $method;
            $methodData['values'][] = (float) Payment::where('payment_method', $method)->sum('amount_paid');
        }

        return [
            'monthly' => $monthlyData,
            'classes' => $classData,
            'methods' => $methodData,
        ];
    }

    private function getInsights(): array
    {
        $insights = [];

        // Class with highest unpaid balances
        $classes = ['S1', 'S2', 'S3', 'S4', 'S5', 'S6'];
        $maxBalance = 0;
        $worstClass = '';
        foreach ($classes as $class) {
            $students = Student::active()->byClass($class)->get();
            $balance = $students->sum('balance');
            if ($balance > $maxBalance) {
                $maxBalance = $balance;
                $worstClass = $class;
            }
        }
        if ($worstClass) {
            $insights[] = "Class {$worstClass} has the highest unpaid balance of " . number_format($maxBalance, 0) . " RWF.";
        }

        // Revenue growth
        $thisMonth = Payment::whereMonth('payment_date', date('m'))
            ->whereYear('payment_date', date('Y'))
            ->sum('amount_paid');
        $lastMonth = Payment::whereMonth('payment_date', date('m') - 1)
            ->whereYear('payment_date', date('Y'))
            ->sum('amount_paid');
        if ($lastMonth > 0) {
            $growth = round((($thisMonth - $lastMonth) / $lastMonth) * 100, 1);
            $direction = $growth >= 0 ? 'increased' : 'decreased';
            $insights[] = "Revenue {$direction} by " . abs($growth) . "% compared to last month.";
        }

        // Most popular payment method
        $topMethod = Payment::select('payment_method', DB::raw('SUM(amount_paid) as total'))
            ->groupBy('payment_method')
            ->orderByDesc('total')
            ->first();
        if ($topMethod) {
            $insights[] = "{$topMethod->payment_method} is the most used payment method.";
        }

        // Payment peak day (using PHP to avoid SQLite incompatibility)
        $allPayments = Payment::select('payment_date')->get();
        if ($allPayments->isNotEmpty()) {
            $dayCounts = [];
            foreach ($allPayments as $p) {
                $dayName = $p->payment_date->format('l');
                $dayCounts[$dayName] = ($dayCounts[$dayName] ?? 0) + 1;
            }
            arsort($dayCounts);
            $peakDay = array_key_first($dayCounts);
            if ($peakDay) {
                $insights[] = "Most payments are made on {$peakDay}s.";
            }
        }

        // Total collection rate
        $totalStudents = Student::active()->count();
        $fullyPaid = Student::active()->get()->filter(fn($s) => $s->payment_status === 'fully_paid')->count();
        if ($totalStudents > 0) {
            $rate = round(($fullyPaid / $totalStudents) * 100, 1);
            $insights[] = "{$rate}% of students have fully paid their fees.";
        }

        return $insights;
    }

    private function getTopClasses(): array
    {
        $classes = ['S1', 'S2', 'S3', 'S4', 'S5', 'S6'];
        $data = [];
        foreach ($classes as $class) {
            $students = Student::active()->byClass($class)->get();
            $totalFees = $students->sum('total_fees');
            $totalPaid = $students->sum('total_paid');
            $data[] = [
                'name' => $class,
                'total_fees' => $totalFees,
                'total_paid' => $totalPaid,
                'percentage' => $totalFees > 0 ? round(($totalPaid / $totalFees) * 100, 1) : 0,
                'student_count' => $students->count(),
            ];
        }
        usort($data, fn($a, $b) => $b['percentage'] <=> $a['percentage']);
        return $data;
    }
}
