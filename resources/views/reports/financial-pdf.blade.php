<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Financial Report - {{ date('Y-m-d') }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #6366f1; padding-bottom: 15px; }
        .header h1 { color: #6366f1; font-size: 20px; margin: 0; }
        .header p { color: #666; font-size: 10px; margin: 3px 0; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        th { background: #6366f1; color: white; padding: 8px 10px; text-align: left; font-size: 10px; }
        td { padding: 6px 10px; border-bottom: 1px solid #eee; }
        .total { font-weight: bold; color: #059669; font-size: 16px; }
        .footer { margin-top: 30px; text-align: center; font-size: 9px; color: #999; border-top: 1px solid #eee; padding-top: 15px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $school['name'] }}</h1>
        <p>{{ $school['address'] }} | {{ $school['phone'] }} | {{ $school['email'] }}</p>
        <h2 style="margin-top: 15px; font-size: 16px;">Financial Report</h2>
        <p>Generated on {{ now()->format('d F Y') }}</p>
    </div>

    <p style="text-align: right; font-size: 14px;">Total Collected: <span class="total">{{ number_format($totalCollected, 0) }} RWF</span></p>

    <table>
        <thead>
            <tr><th>Date</th><th>Receipt</th><th>Student</th><th>Fee Type</th><th>Amount</th><th>Method</th></tr>
        </thead>
        <tbody>
            @foreach($payments as $payment)
                <tr>
                    <td>{{ $payment->payment_date->format('d M Y') }}</td>
                    <td style="font-family: monospace;">{{ $payment->receipt_number }}</td>
                    <td>{{ $payment->student->name ?? 'Deleted' }}</td>
                    <td>{{ $payment->fee?->category?->name ?? 'N/A' }}</td>
                    <td style="text-align: right;">{{ number_format($payment->amount_paid, 0) }} RWF</td>
                    <td>{{ $payment->payment_method }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>SMARTFEE PRO - Intelligent School Fee Management System | {{ $school['name'] }}</p>
        <p>This is a computer-generated report.</p>
    </div>
</body>
</html>
