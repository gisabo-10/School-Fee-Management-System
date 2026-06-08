<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Student Balance Report</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #6366f1; padding-bottom: 15px; }
        .header h1 { color: #6366f1; font-size: 18px; margin: 0; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        th { background: #6366f1; color: white; padding: 6px 8px; text-align: left; font-size: 9px; }
        td { padding: 5px 8px; border-bottom: 1px solid #eee; }
        .paid { color: #059669; } .balance { color: #dc2626; }
        .footer { margin-top: 30px; text-align: center; font-size: 8px; color: #999; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $school['name'] }}</h1>
        <h2 style="font-size: 14px;">Student Balance Report</h2>
        <p>Generated on {{ now()->format('d F Y') }}</p>
        <p>Total Fees: {{ number_format($totalFees, 0) }} RWF | Total Paid: {{ number_format($totalPaid, 0) }} RWF | Balance: {{ number_format($totalFees - $totalPaid, 0) }} RWF</p>
    </div>
    <table>
        <thead><tr><th>Reg No.</th><th>Student</th><th>Class</th><th>Total Fees</th><th>Total Paid</th><th>Balance</th><th>%</th></tr></thead>
        <tbody>
            @foreach($students as $student)
                <tr>
                    <td>{{ $student->registration_number }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->class }}</td>
                    <td style="text-align: right;">{{ number_format($student->total_fees, 0) }}</td>
                    <td style="text-align: right;" class="paid">{{ number_format($student->total_paid, 0) }}</td>
                    <td style="text-align: right;" class="balance">{{ number_format($student->balance, 0) }}</td>
                    <td style="text-align: right;">{{ $student->payment_percentage }}%</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="footer"><p>SMARTFEE PRO - Intelligent School Fee Management System</p></div>
</body>
</html>
