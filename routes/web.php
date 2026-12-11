<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FundSystemController;
use App\Http\Controllers\StudentRegistrationController;
use App\Http\Controllers\StudentDashboardController;
use Illuminate\Support\Facades\Route;

// ============================
// AUTH - OFFICER LOGIN
// ============================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ============================
// PUBLIC - STUDENT REGISTRATION
// No login required, so officers do not need to input students one by one
// ============================
Route::get('/student-register', [StudentRegistrationController::class, 'create'])
    ->name('student.register');
Route::post('/student-register', [StudentRegistrationController::class, 'store'])
    ->name('student.register.store');

// ============================
// PUBLIC - STUDENT LOGIN
// No login required, must stay outside auth group
// ============================
Route::get('/student-login', [StudentDashboardController::class, 'showLogin'])->name('student-login');
Route::post('/student-login', [StudentDashboardController::class, 'login']);

// ============================
// PUBLIC - STUDENT FORGOT PASSWORD
// No login required, must stay outside auth group
// ============================
Route::get('/student-forgot-password', [AuthController::class, 'showForgotPassword'])->name('student.forgot');
Route::post('/student-forgot-password', [AuthController::class, 'resetPassword'])->name('student.forgot.post');

// ============================
// PROTECTED - OFFICER DASHBOARD
// ============================
Route::middleware('auth')->group(function () {
    Route::get('/', [FundSystemController::class, 'index'])->name('fund.index');

    // ============================
    // PROTECTED - STUDENT DASHBOARD
    // Login required
    // ============================
    Route::get('/student-dashboard', [StudentDashboardController::class, 'index'])->name('student-dashboard');
    Route::post('/student-logout', [StudentDashboardController::class, 'logout'])->name('student-logout');

    // Academic Years, Semesters & Courses
    Route::post('/academic-years', [FundSystemController::class, 'storeAcademicYear'])->name('academic-years.store');
    Route::post('/academic-years/{academicYear}/activate', [FundSystemController::class, 'activateAcademicYear'])->name('academic-years.activate');
    Route::delete('/academic-years/{academicYear}', [FundSystemController::class, 'destroyAcademicYear'])->name('academic-years.destroy');
    Route::post('/courses', [FundSystemController::class, 'storeCourse'])->name('courses.store');

    // Students (Master Record, CSV Bulk Import, Template, Update, Delete)
    Route::post('/students', [FundSystemController::class, 'storeStudent'])->name('students.store');
    Route::post('/students/import-csv', [FundSystemController::class, 'importStudentsCsv'])->name('students.import');
    Route::get('/students/csv-template', [FundSystemController::class, 'downloadCsvTemplate'])->name('students.template');
    Route::put('/students/{student}', [FundSystemController::class, 'updateStudent'])->name('students.update');
    Route::delete('/students/{student}', [FundSystemController::class, 'destroyStudent'])->name('students.destroy');

    // Fees & Events (Store, Update, Reactivate/Toggle, Delete)
    Route::post('/fees', [FundSystemController::class, 'storeFee'])->name('fees.store');
    Route::put('/fees/{fee}', [FundSystemController::class, 'updateFee'])->name('fees.update');
    Route::post('/fees/{fee}/toggle', [FundSystemController::class, 'toggleFeeActive'])->name('fees.toggle');
    Route::delete('/fees/{fee}', [FundSystemController::class, 'destroyFee'])->name('fees.destroy');

    // Payments & Receipts (Full Payment Only, Void with Reason, Receipt, Email)
    Route::post('/payments', [FundSystemController::class, 'storePayment'])->name('payments.store');
    Route::post('/payments/{payment}/void', [FundSystemController::class, 'voidPayment'])->name('payments.void');
    Route::delete('/payments/{payment}', [FundSystemController::class, 'destroyPayment'])->name('payments.destroy');
    Route::get('/payments/{payment}/receipt', [FundSystemController::class, 'showReceipt'])->name('payments.receipt');
    Route::post('/payments/{payment}/email', [FundSystemController::class, 'sendEmailReceipt'])->name('payments.email');

    // Expenses & Liquidation Report
    Route::post('/expenses', [FundSystemController::class, 'storeExpense'])->name('expenses.store');
    Route::delete('/expenses/{expense}', [FundSystemController::class, 'destroyExpense'])->name('expenses.destroy');
    Route::get('/liquidation-report', [FundSystemController::class, 'liquidationReport'])->name('reports.liquidation');
});