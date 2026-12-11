<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Official Receipt - {{ $payment->receipt_number }}</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f7fa; padding: 24px; color: #1f2937; }
        .receipt-box { max-width: 520px; margin: 0 auto; background: #fff; padding: 28px; border: 2px solid #1e293b; border-radius: 8px; }
        .header { text-align: center; border-bottom: 1px dashed #94a3b8; padding-bottom: 14px; margin-bottom: 16px; }
        .header h2 { margin: 0; font-size: 18px; }
        .header p { margin: 4px 0 0; font-size: 12px; color: #475569; }
        .row { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 14px; }
        .total { border-top: 1px dashed #94a3b8; padding-top: 12px; margin-top: 12px; font-size: 17px; font-weight: bold; }
        .actions { max-width: 520px; margin: 16px auto; display: flex; gap: 10px; flex-wrap: wrap; }
        button, a.btn { background: #2563eb; color: #fff; border: none; padding: 9px 14px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600; cursor: pointer; }
        .btn-green { background: #16a34a; }
        .btn-gray { background: #4b5563; }
        .status { max-width: 520px; margin: 0 auto 12px; background: #dcfce7; color: #166534; padding: 10px 14px; border-radius: 6px; font-size: 13px; }
        .err { max-width: 520px; margin: 0 auto 12px; background: #fee2e2; color: #991b1b; padding: 10px 14px; border-radius: 6px; font-size: 13px; }
        @media print { body { background: #fff; padding: 0; } .actions, .status, .err { display: none; } }
    </style>
</head>
<body>
    @if(session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    @if($errors->any())
        <div class="err">{{ $errors->first() }}</div>
    @endif

    <div class="receipt-box">
        <div class="header">
            <h2>SOCIETY OF INFORMATION TECHNOLOGY STUDENTS (SiTES)</h2>
            <p>Eastern Visayas State University - Tanauan Campus</p>
            <p><strong>OFFICIAL PAYMENT RECEIPT</strong></p>
        </div>

        <div class="row"><span>Receipt Number:</span><strong>{{ $payment->receipt_number }}</strong></div>
        <div class="row"><span>Academic Year:</span><span>{{ $payment->academicYear?->name }}</span></div>
        <div class="row"><span>Date &amp; Time:</span><span>{{ $payment->paid_at?->format('M d, Y h:i A') }}</span></div>
        <hr>
        <div class="row"><span>School ID:</span><strong>{{ $payment->student?->school_id }}</strong></div>
        <div class="row"><span>Student Name:</span><span>{{ $payment->student?->full_name }}</span></div>
        <div class="row"><span>Course / Yr / Sec:</span><span>{{ $payment->student?->course_year_section }}</span></div>
        <div class="row"><span>Email:</span><span>{{ $payment->student?->email ?? 'N/A' }}</span></div>
        <hr>
        <div class="row"><span>Fee Paid:</span><span>{{ $payment->fee?->name }} (&#8369;{{ number_format((float) $payment->fee?->amount, 2) }})</span></div>
        <div class="row total"><span>AMOUNT PAID THIS RECEIPT:</span><span>&#8369;{{ number_format((float) $payment->amount_paid, 2) }}</span></div>
        <div class="row"><span>Total Paid for Fee:</span><span>&#8369;{{ number_format($totalPaidForFee, 2) }}</span></div>
        <div class="row">
            <span>Remaining Fee Balance:</span>
            <strong>&#8369;{{ number_format($remainingBalance, 2) }} ({{ $remainingBalance <= 0 ? 'FULLY PAID' : 'PARTIAL' }})</strong>
        </div>

        <p style="margin-top: 24px; font-size: 12px; text-align: center; color: #64748b;">
            System-Generated Receipt &bull; SiTES Treasurer's Office
            @if($payment->email_queued_at)
                <br>E-Receipt Logged/Queued: {{ $payment->email_queued_at->format('Y-m-d H:i') }}
            @endif
        </p>
    </div>

    <div class="actions">
        <button onclick="window.print()">Print / Save PDF Receipt</button>
        <form method="POST" action="{{ route('payments.email', $payment) }}">
            @csrf
            <button type="submit" class="btn-green">Send / Queue Email Receipt</button>
        </form>
        <a href="#" onclick="if (window.history.length > 1) { window.history.back(); } else { window.location.href = '{{ route('fund.index') }}'; } return false;" class="btn btn-gray">Back</a>
    </div>
</body>
</html>