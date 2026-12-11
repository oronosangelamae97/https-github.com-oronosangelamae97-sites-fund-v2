<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Student;
use App\Models\Fee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class PaymentController extends Controller
{
    /**
     * Store a new payment + auto-send receipt via email
     * Only Treasurer can do this
     */
    public function store(Request $request)
    {
        // 1. Only Treasurer can record payments
        if (Auth::user()->role !== 'treasurer') {
            return back()->withErrors(['error' => 'Access denied. Only the Treasurer can record payments.']);
        }

        // 2. Validate
        $validated = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'student_id' => 'required|exists:students,id',
            'fee_id' => 'required|exists:fees,id',
            'amount_paid' => 'required|numeric|min:0.01',
        ]);

        // 3. Get student & fee
        $student = Student::findOrFail($validated['student_id']);
        $fee = Fee::findOrFail($validated['fee_id']);

        // 4. Generate Receipt Number - e.g. SiTES -2026-0001
        $year = now()->format('Y');
        $count = Payment::whereYear('created_at', now()->year)->count() + 1;
        $receiptNumber = 'SiTES -' . $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

        // 5. Save payment
        $payment = Payment::create([
            'academic_year_id' => $validated['academic_year_id'],
            'student_id' => $student->id,
            'fee_id' => $fee->id,
            'amount_paid' => $validated['amount_paid'],
            'receipt_number' => $receiptNumber,
            'paid_at' => now(),
            'recorded_by' => Auth::id(),
        ]);

        // 6. Auto-send receipt via email to student
        if ($student->email) {
            try {
                Mail::send('emails.receipt', ['payment' => $payment], function ($message) use ($payment, $student) {
                    $message->to($student->email)
                            ->subject('SiTES  E-Receipt #' . $payment->receipt_number);
                });
            } catch (\Exception $e) {
                // Don't fail the payment if email fails (e.g. no internet)
                // Payment is still saved, Treasurer can resend via Receipt button
                \Log::warning('Receipt email failed for ' . $student->email . ': ' . $e->getMessage());
            }
        }

        return back()->with('status', 'Payment recorded! Receipt #' . $receiptNumber . ' sent to ' . ($student->email ?? 'student') . '.');
    }

    /**
     * Show printable receipt
     * Treasurer, President, Auditor can all view
     */
    public function receipt(Payment $payment)
    {
        // Load relations for receipt view
        $payment->load(['student', 'fee', 'academicYear']);

        return view('payments.receipt', [
            'payment' => $payment,
            'activeYear' => $payment->academicYear,
        ]);
    }

    /**
     * Void / Delete a payment
     * Only Treasurer can void
     */
    public function destroy(Payment $payment)
    {
        if (Auth::user()->role !== 'treasurer') {
            return back()->withErrors(['error' => 'Access denied. Only the Treasurer can void payments.']);
        }

        $payment->delete();

        return back()->with('status', 'Payment voided successfully.');
    }

    /**
     * Resend receipt manually via Receipt button
     * Optional - if student says hindi dumating yung email
     */
    public function resendReceipt(Payment $payment)
    {
        if (Auth::user()->role !== 'treasurer') {
            return back()->withErrors(['error' => 'Access denied.']);
        }

        $payment->load(['student', 'fee']);

        if (!$payment->student || !$payment->student->email) {
            return back()->withErrors(['error' => 'Student has no email address.']);
        }

        try {
            Mail::send('emails.receipt', ['payment' => $payment], function ($message) use ($payment) {
                $message->to($payment->student->email)
                        ->subject('SiTES  E-Receipt #' . $payment->receipt_number . ' (Resent)');
            });
            return back()->with('status', 'Receipt resent to ' . $payment->student->email);
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to send email: ' . $e->getMessage()]);
        }
    }
}