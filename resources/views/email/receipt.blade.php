<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>E-Receipt</title></head>
<body style="font-family:Arial,sans-serif;background:#F2F4F8;padding:20px;">
<div style="max-width:500px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden;">
  <div style="background:#1B2A4A;color:#fff;padding:20px;text-align:center;">
    <h2 style="margin:0;">SITeS FUND SYSTEM</h2>
    <p style="margin:4px 0 0;font-size:12px;opacity:.8;">EVSU Tanauan Campus</p>
  </div>
  <div style="padding:24px;">
    <p>Hi {{ $payment->student->full_name }},</p>
    <p>Thank you for your payment. Here is your official e-receipt:</p>
    <table style="width:100%;font-size:14px;">
      <tr><td style="color:#64748B;">Receipt #:</td><td><strong>{{ $payment->receipt_number }}</strong></td></tr>
      <tr><td style="color:#64748B;">Student:</td><td>{{ $payment->student->full_name }} ({{ $payment->student->school_id }})</td></tr>
      <tr><td style="color:#64748B;">Fee:</td><td>{{ $payment->fee?->name }}</td></tr>
      <tr><td style="color:#64748B;">Amount Paid:</td><td><strong>₱{{ number_format((float)$payment->amount_paid, 2) }}</strong></td></tr>
      <tr><td style="color:#64748B;">Date:</td><td>{{ $payment->paid_at?->format('F d, Y h:i A') }}</td></tr>
    </table>
    <p style="font-size:12px;color:#64748B;">Please keep this receipt for your records.</p>
  </div>
</div>
</body></html>