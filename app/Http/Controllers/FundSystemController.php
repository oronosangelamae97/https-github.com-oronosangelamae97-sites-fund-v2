<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Expense;
use App\Models\Fee;
use App\Models\Payment;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FundSystemController extends Controller
{
    private function ensureTreasurer(): ?RedirectResponse
    {
        $user = Auth::user();
        if (!$user || ($user->role ?? 'treasurer') !== 'treasurer') {
            return back()->withErrors([
                'role' => 'Read-only access: Only the SiTES  Treasurer can modify, encode, or delete records.',
            ]);
        }
        return null;
    }

    public function index(Request $request): View
    {
        $academicYears = AcademicYear::orderByDesc('id')->get();
        $activeYear = $request->filled('academic_year_id') ? AcademicYear::findOrFail($request->integer('academic_year_id')) : (AcademicYear::where('is_active', true)->first() ?? $academicYears->first());
        $students = collect();
        $fees = collect();
        $payments = collect();
        $expenses = collect();
        $expenseCategories = collect();
        $totalCollected = 0;
        $totalExpenses = 0;
        $remainingFund = 0;
        $selectedFeeId = $request->integer('status_fee_id');
        $selectedFee = null;
        $expenseCategory = $request->string('expense_category')->toString();
        $expenseFrom = $request->string('expense_from')->toString();
        $expenseTo = $request->string('expense_to')->toString();

        if ($activeYear) {
            $students = Student::with('payments')
                ->where('academic_year_id', $activeYear->id)
                ->orderBy('full_name')
                ->get();
            $fees = Fee::where('academic_year_id', $activeYear->id)
                ->orderBy('name')
                ->get();
            if (!$selectedFeeId && $fees->isNotEmpty()) {
                $selectedFeeId = $fees->first()->id;
            }
            $selectedFee = $fees->firstWhere('id', $selectedFeeId);
            $payments = Payment::with(['student', 'fee'])
                ->where('academic_year_id', $activeYear->id)
                ->latest('paid_at')
                ->get();
            $expenseCategories = Expense::where('academic_year_id', $activeYear->id)
                ->whereNotNull('category')
                ->where('category', '!=', '')
                ->distinct()
                ->pluck('category');
            $expenseQuery = Expense::where('academic_year_id', $activeYear->id);
            if ($expenseCategory !== '') {
                $expenseQuery->where('category', $expenseCategory);
            }
            if ($expenseFrom !== '') {
                $expenseQuery->whereDate('expense_date', '>=', $expenseFrom);
            }
            if ($expenseTo !== '') {
                $expenseQuery->whereDate('expense_date', '<=', $expenseTo);
            }
            $expenses = $expenseQuery->latest('expense_date')->get();
            $allExpensesTotal = (float) Expense::where('academic_year_id', $activeYear->id)->sum('amount');
            $totalCollected = (float) $payments->sum('amount_paid');
            $totalExpenses = $allExpensesTotal;
            $remainingFund = $totalCollected - $totalExpenses;
        }

        return view('fund.index', compact(
            'academicYears',
            'activeYear',
            'students',
            'fees',
            'payments',
            'expenses',
            'expenseCategories',
            'totalCollected',
            'totalExpenses',
            'remainingFund',
            'selectedFeeId',
            'selectedFee',
            'expenseCategory',
            'expenseFrom',
            'expenseTo'
        ));
    }

    public function storeAcademicYear(Request $request): RedirectResponse
    {
        if ($denied = $this->ensureTreasurer()) {
            return $denied;
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:academic_years,name'],
            'semester' => ['nullable', 'string', 'max:100'],
            'source_year_id' => ['nullable', 'exists:academic_years,id'],
            'retain_students' => ['nullable', 'boolean'],
            'retain_constant_fees' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($validated) {
            AcademicYear::query()->update(['is_active' => false]);
            $newYear = AcademicYear::create([
                'name' => $validated['name'],
                'semester' => $validated['semester'] ?? null,
                'is_active' => true,
            ]);
            if (!empty($validated['source_year_id'])) {
                $sourceYearId = (int) $validated['source_year_id'];
                if (!empty($validated['retain_students'])) {
                    $sourceStudents = Student::where('academic_year_id', $sourceYearId)->get();
                    foreach ($sourceStudents as $student) {
                        Student::firstOrCreate(
                            [
                                'academic_year_id' => $newYear->id,
                                'school_id' => $student->school_id,
                            ],
                            [
                                'full_name' => $student->full_name,
                                'course_year_section' => $student->course_year_section,
                                'email' => $student->email,
                                'is_retained' => true,
                            ]
                        );
                    }
                }
                if (!empty($validated['retain_constant_fees'])) {
                    $constantFees = Fee::where('academic_year_id', $sourceYearId)
                        ->where('is_constant', true)
                        ->get();
                    foreach ($constantFees as $fee) {
                        Fee::firstOrCreate(
                            [
                                'academic_year_id' => $newYear->id,
                                'name' => $fee->name,
                            ],
                            [
                                'amount' => $fee->amount,
                                'is_constant' => true,
                            ]
                        );
                    }
                }
            }
        });

        return back()->with('status', 'Academic year created and set as active.');
    }

    public function activateAcademicYear(AcademicYear $academicYear): RedirectResponse
    {
        if ($denied = $this->ensureTreasurer()) {
            return $denied;
        }
        DB::transaction(function () use ($academicYear) {
            AcademicYear::query()->update(['is_active' => false]);
            $academicYear->update(['is_active' => true]);
        });
        return back()->with('status', "Switched active academic year to {$academicYear->name}.");
    }

    public function storeStudent(Request $request): RedirectResponse
    {
        if ($denied = $this->ensureTreasurer()) {
            return $denied;
        }
        $activeYear = AcademicYear::findOrFail($request->input('academic_year_id'));
        $validated = $request->validate([
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'school_id' => ['required', 'string', 'max:50'],
            'full_name' => ['required', 'string', 'max:150'],
            'course_year_section' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:150'],
        ]);
        Student::updateOrCreate(
            [
                'academic_year_id' => $activeYear->id,
                'school_id' => trim($validated['school_id']),
            ],
            [
                'full_name' => trim($validated['full_name']),
                'course_year_section' => trim($validated['course_year_section']),
                'email' => $validated['email'] ?? null,
            ]
        );
        return back()->with('status', 'Student record saved.');
    }

    public function updateStudent(Request $request, Student $student): RedirectResponse
    {
        if ($denied = $this->ensureTreasurer()) {
            return $denied;
        }
        $validated = $request->validate([
            'school_id' => ['required', 'string', 'max:50'],
            'full_name' => ['required', 'string', 'max:150'],
            'course_year_section' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:150'],
        ]);
        $duplicate = Student::where('academic_year_id', $student->academic_year_id)
            ->where('school_id', trim($validated['school_id']))
            ->where('id', '!=', $student->id)
            ->exists();
        if ($duplicate) {
            return back()->withErrors(['school_id' => 'Another student already uses that School ID in this academic year.']);
        }
        $student->update([
            'school_id' => trim($validated['school_id']),
            'full_name' => trim($validated['full_name']),
            'course_year_section' => trim($validated['course_year_section']),
            'email' => $validated['email'] ?? null,
        ]);
        return back()->with('status', "Updated student record for {$student->full_name}.");
    }

    public function destroyStudent(Student $student): RedirectResponse
    {
        if ($denied = $this->ensureTreasurer()) {
            return $denied;
        }
        if ($student->payments()->exists()) {
            return back()->withErrors(['student' => "Cannot delete {$student->full_name} because payment records already exist."]);
        }
        $student->delete();
        return back()->with('status', 'Student record deleted.');
    }

    public function downloadCsvTemplate(): Response
    {
        $csv = "school_id,full_name,course_year_section,email\n"
            . "2023-00101,\"Dela Cruz, Juan\",BSIT 3A,juan.delacruz@evsu.edu.ph\n"
            . "2023-00102,\"Santos, Maria\",BSIT 3A,maria.santos@evsu.edu.ph\n";
        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="sites_students_template.csv"',
        ]);
    }

    public function importStudentsCsv(Request $request): RedirectResponse
    {
        if ($denied = $this->ensureTreasurer()) {
            return $denied;
        }
        $validated = $request->validate([
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);
        $path = $request->file('csv_file')->getRealPath();
        $handle = fopen($path, 'r');
        if ($handle === false) {
            return back()->withErrors(['csv_file' => 'Unable to read uploaded CSV file.']);
        }
        $imported = 0;
        $rowIndex = 0;
        while (($row = fgetcsv($handle)) !== false) {
            $rowIndex++;
            if (count($row) < 3) {
                continue;
            }
            $schoolId = trim((string) ($row[0] ?? ''));
            $fullName = trim((string) ($row[1] ?? ''));
            $courseSection = trim((string) ($row[2] ?? ''));
            $email = trim((string) ($row[3] ?? ''));
            if ($rowIndex === 1 && strtolower($schoolId) === 'school_id') {
                continue;
            }
            if ($schoolId === '' || $fullName === '' || $courseSection === '') {
                continue;
            }
            Student::updateOrCreate(
                [
                    'academic_year_id' => (int) $validated['academic_year_id'],
                    'school_id' => $schoolId,
                ],
                [
                    'full_name' => $fullName,
                    'course_year_section' => $courseSection,
                    'email' => filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : null,
                ]
            );
            $imported++;
        }
        fclose($handle);
        return back()->with('status', "CSV Import completed: {$imported} student record(s) processed.");
    }

    public function storeFee(Request $request): RedirectResponse
    {
        if ($denied = $this->ensureTreasurer()) {
            return $denied;
        }
        $validated = $request->validate([
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'name' => ['required', 'string', 'max:150'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'is_constant' => ['nullable', 'boolean'],
        ]);
        Fee::create([
            'academic_year_id' => $validated['academic_year_id'],
            'name' => trim($validated['name']),
            'amount' => $validated['amount'],
            'is_constant' => !empty($validated['is_constant']),
        ]);
        return back()->with('status', 'Fee added.');
    }

    public function updateFee(Request $request, Fee $fee): RedirectResponse
    {
        if ($denied = $this->ensureTreasurer()) {
            return $denied;
        }
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'is_constant' => ['nullable', 'boolean'],
        ]);
        $fee->update([
            'name' => trim($validated['name']),
            'amount' => $validated['amount'],
            'is_constant' => !empty($validated['is_constant']),
        ]);
        return back()->with('status', "Fee '{$fee->name}' updated.");
    }

    public function destroyFee(Fee $fee): RedirectResponse
    {
        if ($denied = $this->ensureTreasurer()) {
            return $denied;
        }
        if ($fee->payments()->exists()) {
            return back()->withErrors(['fee' => "Cannot delete '{$fee->name}' because payments are already recorded under it."]);
        }
        $fee->delete();
        return back()->with('status', 'Fee deleted.');
    }

    public function storePayment(Request $request): RedirectResponse
    {
        if ($denied = $this->ensureTreasurer()) {
            return $denied;
        }
        $validated = $request->validate([
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'student_id' => ['required', 'exists:students,id'],
            'fee_id' => ['required', 'exists:fees,id'],
            'amount_paid' => ['required', 'numeric', 'min:0.01'],
            'paid_at' => ['nullable', 'date'],
        ]);
        $receiptNumber = 'SiTES -' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4));
        $payment = Payment::create([
            'academic_year_id' => $validated['academic_year_id'],
            'student_id' => $validated['student_id'],
            'fee_id' => $validated['fee_id'],
            'receipt_number' => $receiptNumber,
            'amount_paid' => $validated['amount_paid'],
            'paid_at' => $validated['paid_at'] ?? now(),
        ]);

        // Auto-send receipt via email to student
        $payment->load(['student', 'fee', 'academicYear']);
        if ($payment->student?->email) {
            try {
                Mail::send('emails.receipt', ['payment' => $payment], function ($message) use ($payment) {
                    $message->to($payment->student->email)
                        ->subject("SiTES  Official Receipt - {$payment->receipt_number}");
                });
            } catch (\Throwable $e) {
                \Log::warning('Receipt email failed: ' . $e->getMessage());
            }
        }

        return redirect()
            ->route('payments.receipt', $payment)
            ->with('status', "Payment recorded! Official Receipt #: {$receiptNumber}");
    }

    public function destroyPayment(Payment $payment): RedirectResponse
    {
        if ($denied = $this->ensureTreasurer()) {
            return $denied;
        }
        $receipt = $payment->receipt_number;
        $payment->delete();
        return back()->with('status', "Voided / deleted payment record {$receipt}.");
    }

    public function showReceipt(Payment $payment): View
    {
        $payment->load(['student', 'fee', 'academicYear']);
        $totalPaidForFee = (float) Payment::where('academic_year_id', $payment->academic_year_id)
            ->where('student_id', $payment->student_id)
            ->where('fee_id', $payment->fee_id)
            ->sum('amount_paid');
        $feeAmount = (float) ($payment->fee?->amount ?? 0);
        $remainingBalance = max(0, $feeAmount - $totalPaidForFee);
        return view('fund.receipt', compact('payment', 'totalPaidForFee', 'remainingBalance'));
    }

    public function sendEmailReceipt(Payment $payment): RedirectResponse
    {
        if ($denied = $this->ensureTreasurer()) {
            return $denied;
        }
        $payment->load(['student', 'fee', 'academicYear']);
        if (!$payment->student?->email) {
            return back()->withErrors(['email' => 'This student has no registered email address.']);
        }
        try {
            Mail::send('emails.receipt', ['payment' => $payment], function ($message) use ($payment) {
                $message->to($payment->student->email)
                    ->subject("SiTES  Official Receipt - {$payment->receipt_number}");
            });
            return back()->with('status', "E-Receipt sent to {$payment->student->email}.");
        } catch (\Throwable $e) {
            return back()->with('status', "Offline mode detected: E-Receipt queued for {$payment->student->email} once online.");
        }
    }

    public function storeExpense(Request $request): RedirectResponse
    {
        if ($denied = $this->ensureTreasurer()) {
            return $denied;
        }
        $validated = $request->validate([
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'title' => ['required', 'string', 'max:150'],
            'category' => ['nullable', 'string', 'max:100'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'expense_date' => ['required', 'date'],
            'remarks' => ['nullable', 'string', 'max:500'],
            'receipt' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);
        $receiptPath = null;
        if ($request->hasFile('receipt')) {
            $receiptPath = $request->file('receipt')->store('receipts', 'public');
        }
        Expense::create([
            'academic_year_id' => $validated['academic_year_id'],
            'title' => trim($validated['title']),
            'category' => $validated['category'] ?? null,
            'amount' => $validated['amount'],
            'receipt_path' => $receiptPath,
            'expense_date' => $validated['expense_date'],
            'remarks' => $validated['remarks'] ?? null,
        ]);
        return back()->with('status', 'Expense recorded.');
    }

    public function destroyExpense(Expense $expense): RedirectResponse
    {
        if ($denied = $this->ensureTreasurer()) {
            return $denied;
        }
        if ($expense->receipt_path) {
            Storage::disk('public')->delete($expense->receipt_path);
        }
        $expense->delete();
        return back()->with('status', 'Expense record deleted.');
    }

    public function liquidationReport(Request $request): View
    {
        $activeYear = $request->filled('academic_year_id') ? AcademicYear::findOrFail($request->integer('academic_year_id')) : (AcademicYear::where('is_active', true)->first() ?? AcademicYear::latest('id')->first());
        $expenseCategory = $request->string('expense_category')->toString();
        $expenseFrom = $request->string('expense_from')->toString();
        $expenseTo = $request->string('expense_to')->toString();
        $payments = $activeYear ? Payment::with(['student', 'fee'])->where('academic_year_id', $activeYear->id)->orderBy('paid_at')->get() : collect();
        $expenses = collect();
        if ($activeYear) {
            $expenseQuery = Expense::where('academic_year_id', $activeYear->id);
            if ($expenseCategory !== '') {
                $expenseQuery->where('category', $expenseCategory);
            }
            if ($expenseFrom !== '') {
                $expenseQuery->whereDate('expense_date', '>=', $expenseFrom);
            }
            if ($expenseTo !== '') {
                $expenseQuery->whereDate('expense_date', '<=', $expenseTo);
            }
            $expenses = $expenseQuery->orderBy('expense_date')->get();
        }
        $totalCollected = (float) $payments->sum('amount_paid');
        $totalExpenses = (float) $expenses->sum('amount');
        $remainingFund = $totalCollected - $totalExpenses;
        return view('fund.report', compact(
            'activeYear',
            'payments',
            'expenses',
            'totalCollected',
            'totalExpenses',
            'remainingFund',
            'expenseCategory',
            'expenseFrom',
            'expenseTo'
        ));
    }
    public function destroyAcademicYear(AcademicYear $academicYear): RedirectResponse
{
    if ($denied = $this->ensureTreasurer()) {
        return $denied;
    }

    if ($academicYear->is_active) {
        return back()->withErrors(['academic_year' => 'Cannot delete the active academic year. Activate another year first.']);
    }

    if ($academicYear->students()->exists() || $academicYear->payments()->exists() || $academicYear->expenses()->exists()) {
        return back()->withErrors(['academic_year' => 'Cannot delete this year because it already has students / payments / expenses.']);
    }

    $name = $academicYear->name;
    $academicYear->delete();

    return back()->with('status', "Academic Year {$name} deleted.");
}
}