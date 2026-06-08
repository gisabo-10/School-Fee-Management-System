<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Student;
use App\Models\Fee;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['student', 'fee.category', 'recorder']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('receipt_number', 'like', "%{$search}%")
                  ->orWhereHas('student', fn($s) => $s->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('method')) {
            $query->where('payment_method', $request->method);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('payment_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('payment_date', '<=', $request->date_to);
        }

        $payments = $query->latest()->paginate(20);
        $totalCollected = $query->sum('amount_paid');
        $methods = ['Cash', 'Mobile Money', 'Bank'];

        return view('payments.index', compact('payments', 'totalCollected', 'methods'));
    }

    public function create()
    {
        $students = Student::active()->get();
        $fees = Fee::with('category')->where('is_active', true)->get();
        $methods = ['Cash', 'Mobile Money', 'Bank'];
        return view('payments.create', compact('students', 'fees', 'methods'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'fee_id' => 'required|exists:fees,id',
            'amount_paid' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:Cash,Mobile Money,Bank',
            'reference_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:500',
            'payment_date' => 'required|date',
        ]);

        $student = Student::findOrFail($validated['student_id']);
        $validated['balance_before'] = $student->balance;
        $validated['balance_after'] = max(0, $validated['balance_before'] - $validated['amount_paid']);
        $validated['receipt_number'] = Payment::generateReceiptNumber();
        $validated['recorded_by'] = auth()->id();

        Payment::create($validated);

        ActivityLog::log('Recorded payment', 'Payment',
            "Payment of " . number_format($validated['amount_paid'], 0) . " RWF recorded for {$student->name} (Receipt: {$validated['receipt_number']})");

        return redirect()->route('payments.index')
            ->with('success', 'Payment recorded successfully. Receipt: ' . $validated['receipt_number']);
    }

    public function show(Payment $payment)
    {
        $payment->load(['student', 'fee.category', 'recorder']);
        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        $students = Student::active()->get();
        $fees = Fee::with('category')->where('is_active', true)->get();
        $methods = ['Cash', 'Mobile Money', 'Bank'];
        return view('payments.edit', compact('payment', 'students', 'fees', 'methods'));
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'fee_id' => 'required|exists:fees,id',
            'amount_paid' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:Cash,Mobile Money,Bank',
            'reference_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:500',
            'payment_date' => 'required|date',
        ]);

        $student = Student::findOrFail($validated['student_id']);
        $validated['balance_before'] = $student->balance;
        $validated['balance_after'] = max(0, $validated['balance_before'] - $validated['amount_paid']);

        $payment->update($validated);

        ActivityLog::log('Updated payment', 'Payment', "Updated payment receipt: {$payment->receipt_number}");

        return redirect()->route('payments.index')
            ->with('success', 'Payment updated successfully.');
    }

    public function destroy(Payment $payment)
    {
        $receipt = $payment->receipt_number;
        $payment->delete();

        ActivityLog::log('Deleted payment', 'Payment', "Deleted payment receipt: {$receipt}");

        return redirect()->route('payments.index')
            ->with('success', 'Payment deleted successfully.');
    }

    public function receipt(Payment $payment)
    {
        $payment->load(['student', 'fee.category', 'recorder']);
        $school = [
            'name' => setting('school_name', 'SMARTFEE PRO School'),
            'address' => setting('school_address', 'Huye District, Rwanda'),
            'phone' => setting('school_phone', '+250 788 000 000'),
            'email' => setting('school_email', 'info@smartfeepro.rw'),
            'website' => 'www.smartfeepro.rw',
        ];
        // Generate QR code for receipt verification
        $verifyUrl = route('payments.verify', ['receipt' => $payment->receipt_number]);
        $qrCode = QrCode::size(100)->generate($verifyUrl);
        $pdf = Pdf::loadView('payments.receipt-pdf', compact('payment', 'school', 'qrCode'));
        return $pdf->download('receipt-' . $payment->receipt_number . '.pdf');
    }

    public function verify(Request $request)
    {
        $receiptNumber = $request->get('receipt');
        $payment = Payment::with(['student', 'fee.category'])
            ->where('receipt_number', $receiptNumber)
            ->first();

        if (!$payment) {
            return view('payments.verify', ['payment' => null, 'error' => 'Receipt not found.']);
        }

        return view('payments.verify', compact('payment'));
    }
}
