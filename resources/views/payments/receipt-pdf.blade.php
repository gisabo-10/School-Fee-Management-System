<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payment Receipt - {{ $payment->receipt_number }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #333; line-height: 1.5; }
        .header { text-align: center; margin-bottom: 25px; border-bottom: 3px solid #6366f1; padding-bottom: 15px; }
        .header h1 { color: #6366f1; font-size: 22px; margin: 0; }
        .header p { color: #666; font-size: 10px; margin: 3px 0; }
        .watermark { position: fixed; top: 40%; left: 20%; font-size: 60px; color: rgba(99, 102, 241, 0.04); transform: rotate(-30deg); font-weight: bold; }
        .receipt-title { text-align: center; font-size: 16px; font-weight: bold; color: #333; margin: 15px 0; text-transform: uppercase; letter-spacing: 2px; }
        .details { width: 100%; margin: 15px 0; border-collapse: collapse; }
        .details tr td { padding: 6px 10px; border-bottom: 1px solid #eee; }
        .details tr td:first-child { font-weight: bold; color: #666; width: 35%; }
        .amount-box { background: #f0fdf4; border: 2px solid #10b981; border-radius: 6px; padding: 12px; text-align: center; margin: 15px 0; }
        .amount-box .amount { font-size: 24px; font-weight: bold; color: #059669; }
        .amount-box .label { font-size: 10px; color: #666; }
        .footer { margin-top: 30px; text-align: center; font-size: 9px; color: #999; border-top: 1px solid #eee; padding-top: 15px; }
        .stamp { border: 2px solid #6366f1; padding: 8px 15px; display: inline-block; border-radius: 4px; color: #6366f1; font-weight: bold; font-size: 9px; }
        .qr-box { border: 2px dashed #6366f1; padding: 8px; border-radius: 5px; display: inline-block; text-align: center; }
        .qr-box img { width: 80px; height: 80px; }
        .status-paid { background: #10b981; color: white; padding: 3px 8px; border-radius: 3px; font-size: 9px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="watermark">SMARTFEE PRO</div>

    <div class="header">
        <h1>{{ $school['name'] ?? 'SMARTFEE PRO School' }}</h1>
        <p>{{ $school['address'] ?? 'Huye District, Rwanda' }} | {{ $school['phone'] ?? '+250 788 000 000' }}</p>
        <p>{{ $school['email'] ?? 'info@smartfeepro.rw' }} | {{ $school['website'] ?? 'www.smartfeepro.rw' }}</p>
    </div>

    <div class="receipt-title">
        Official Payment Receipt
        <span class="status-paid">PAID</span>
    </div>

    <table class="details">
        <tr><td>Receipt Number</td><td style="font-family: monospace; font-weight: bold; color: #6366f1; font-size: 14px;">{{ $payment->receipt_number }}</td></tr>
        <tr><td>Student Name</td><td><strong>{{ $payment->student->name }}</strong></td></tr>
        <tr><td>Registration No.</td><td>{{ $payment->student->registration_number }}</td></tr>
        <tr><td>Class</td><td>{{ $payment->student->class }}</td></tr>
        <tr><td>Fee Type</td><td>{{ $payment->fee?->fee_type ?? $payment->fee?->category?->name ?? 'N/A' }}</td></tr>
        <tr><td>Payment Method</td><td>{{ $payment->payment_method }}</td></tr>
        <tr><td>Reference Number</td><td>{{ $payment->reference_number ?? 'N/A' }}</td></tr>
        <tr><td>Payment Date</td><td>{{ $payment->payment_date->format('d F Y') }}</td></tr>
        <tr><td>Recorded By</td><td>{{ $payment->recorder->name ?? 'N/A' }}</td></tr>
        <tr><td>Balance Before</td><td>{{ number_format($payment->balance_before, 0) }} RWF</td></tr>
        <tr><td>Balance After</td><td>{{ number_format($payment->balance_after, 0) }} RWF</td></tr>
    </table>

    <div class="amount-box">
        <div class="label">Amount Paid</div>
        <div class="amount">{{ number_format($payment->amount_paid, 0) }} RWF</div>
    </div>

    <table width="100%">
        <tr>
            <td width="50%" style="text-align: center; vertical-align: top;">
                <div class="stamp">AUTHORIZED SIGNATURE</div>
                <p style="margin-top: 30px; font-size: 10px; color: #666;">{{ $payment->recorder->name ?? 'Authorized Officer' }}</p>
                <p style="font-size: 9px; color: #999;">{{ $payment->payment_date->format('d F Y') }}</p>
            </td>
            <td width="50%" style="text-align: center; vertical-align: top;">
                <div class="qr-box">
                    <p style="font-size: 9px; color: #6366f1; margin: 0 0 5px 0; font-weight: bold;">SCAN TO VERIFY</p>
                    {!! $qrCode !!}
                    <p style="font-family: monospace; font-weight: bold; font-size: 9px; margin: 5px 0; color: #333;">{{ $payment->receipt_number }}</p>
                    <p style="font-size: 7px; color: #999; margin: 0;">smartfeepro.rw/verify</p>
                </div>
            </td>
        </tr>
    </table>

    <div class="footer">
        <p>This is a computer-generated receipt. Verification code: <strong>{{ substr(md5($payment->receipt_number), 0, 8) }}</strong></p>
        <p>Generated on {{ now()->format('d F Y H:i:s') }}</p>
        <p><strong>SMARTFEE PRO</strong> — Intelligent School Fee Management System</p>
    </div>
</body>
</html>
