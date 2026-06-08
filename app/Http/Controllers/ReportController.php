<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Student;
use App\Models\Fee;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function financial(Request $request)
    {
        $query = Payment::with(['student', 'fee.category']);

        if ($request->filled('date_from')) {
            $query->whereDate('payment_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('payment_date', '<=', $request->date_to);
        }
        if ($request->filled('method')) {
            $query->where('payment_method', $request->method);
        }

        $payments = $query->latest()->get();
        $totalCollected = $payments->sum('amount_paid');
        $methods = ['Cash', 'Mobile Money', 'Bank'];

        // Daily breakdown
        $dailyBreakdown = $payments->groupBy(fn($p) => $p->payment_date->format('Y-m-d'))
            ->map(fn($items, $date) => [
                'date' => $date,
                'count' => $items->count(),
                'total' => $items->sum('amount_paid'),
            ])->sortKeys();

        return view('reports.financial', compact('payments', 'totalCollected', 'methods', 'dailyBreakdown'));
    }

    public function financialPdf(Request $request)
    {
        $query = Payment::with(['student', 'fee.category']);

        if ($request->filled('date_from')) {
            $query->whereDate('payment_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('payment_date', '<=', $request->date_to);
        }

        $payments = $query->latest()->get();
        $totalCollected = $payments->sum('amount_paid');
        $school = [
            'name' => 'SMARTFEE PRO School',
            'address' => 'Huye District, Rwanda',
            'phone' => '+250 788 000 000',
            'email' => 'info@smartfeepro.rw',
        ];

        $pdf = Pdf::loadView('reports.financial-pdf', compact('payments', 'totalCollected', 'school'));
        return $pdf->download('financial-report-' . date('Y-m-d') . '.pdf');
    }

    public function students(Request $request)
    {
        $students = Student::with('payments')->active();

        if ($request->filled('class')) {
            $students->byClass($request->class);
        }
        if ($request->filled('status_filter')) {
            $allStudents = $students->get();
            $students = $allStudents->filter(fn($s) => $s->payment_status === $request->status_filter);
        } else {
            $students = $students->get();
        }

        $totalFees = $students->sum('total_fees');
        $totalPaid = $students->sum('total_paid');
        $totalBalance = $students->sum('balance');

        return view('reports.students', compact('students', 'totalFees', 'totalPaid', 'totalBalance'));
    }

    public function studentsPdf(Request $request)
    {
        $students = Student::with('payments')->active();

        if ($request->filled('class')) {
            $students->byClass($request->class);
        }
        $students = $students->get();

        $totalFees = $students->sum('total_fees');
        $totalPaid = $students->sum('total_paid');
        $school = [
            'name' => 'SMARTFEE PRO School',
            'address' => 'Huye District, Rwanda',
        ];

        $pdf = Pdf::loadView('reports.students-pdf', compact('students', 'totalFees', 'totalPaid', 'school'));
        return $pdf->download('student-balance-report-' . date('Y-m-d') . '.pdf');
    }

    public function classPerformance()
    {
        $classes = ['S1', 'S2', 'S3', 'S4', 'S5', 'S6'];
        $data = [];

        foreach ($classes as $class) {
            $students = Student::active()->byClass($class)->get();
            $totalFees = $students->sum('total_fees');
            $totalPaid = $students->sum('total_paid');
            $data[] = [
                'class' => $class,
                'students' => $students->count(),
                'total_fees' => $totalFees,
                'total_paid' => $totalPaid,
                'balance' => $totalFees - $totalPaid,
                'percentage' => $totalFees > 0 ? round(($totalPaid / $totalFees) * 100, 1) : 0,
            ];
        }

        return view('reports.class-performance', compact('data'));
    }
}
