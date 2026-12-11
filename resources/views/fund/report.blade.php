<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Liquidation Report - {{ $activeYear?->name ?? 'All Terms' }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 28px; color: #111827; }
        .header { text-align: center; margin-bottom: 24px; }
        .header h2, .header h3 { margin: 2px 0; }
        .filter-bar { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; background: #f8fafc; border: 1px solid #cbd5e1; padding: 12px; border-radius: 8px; margin-bottom: 18px; }
        .filter-bar select, .filter-bar input { padding: 7px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; background: #fff; }
        .summary { width: 100%; max-width: 480px; border-collapse: collapse; margin-bottom: 24px; }
        .summary td { border: 1px solid #9ca3af; padding: 8px 12px; font-size: 14px; }
        table.log { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
        table.log th, table.log td { border: 1px solid #9ca3af; padding: 8px 10px; font-size: 12px; text-align: left; vertical-align: top; }
        table.log th { background: #f3f4f6; }
        .particulars-list { margin: 4px 0 0 16px; padding: 0; font-size: 11px; color: #374151; }
        .signatures { display: flex; justify-content: space-between; margin-top: 48px; gap: 24px; }
        .sig-box { width: 30%; text-align: center; border-top: 1px solid #111827; padding-top: 6px; font-size: 13px; }
        .no-print { margin-bottom: 18px; }
        button, a.btn { background: #2563eb; color: #fff; border: none; padding: 8px 14px; border-radius: 6px; text-decoration: none; font-size: 13px; cursor: pointer; display: inline-block; }
        .btn-secondary { background: #4b5563; }
        .btn-gold { background: #d97706; }
        @media print { .no-print, .filter-bar { display: none; } body { margin: 16px; } }
    </style>
</head>
<body>

<div class="no-print">
    <button onclick="window.print()">Print / Save PDF Report</button>
    <a href="{{ route('fund.index', ['academic_year_id' => $activeYear?->id]) }}" class="btn btn-secondary">Back to Dashboard</a>
</div>

<form method="GET" action="{{ route('reports.liquidation') }}" class="filter-bar">
    <label><strong>Filter Report:</strong></label>

    <select name="start_year">
        <option value="">All Academic Years</option>
        @foreach(($academicYears ?? collect())->unique('start_year') as $yr)
            @if($yr->start_year)
                <option value="{{ $yr->start_year }}" @selected((string)($startYear ?? request('start_year')) === (string)$yr->start_year)>
                    A.Y. {{ $yr->start_year }}-{{ $yr->end_year ?? ($yr->start_year + 1) }}
                </option>
            @endif
        @endforeach
    </select>

    <select name="semester">
        <option value="">All Semesters</option>
        <option value="1" @selected((string)($semester ?? request('semester')) === '1')>1 — 1st Semester</option>
        <option value="2" @selected((string)($semester ?? request('semester')) === '2')>2 — 2nd Semester</option>
        <option value="3" @selected((string)($semester ?? request('semester')) === '3')>3 — Summer</option>
    </select>

    <select name="fee_id">
        <option value="">All Fees / Events</option>
        @foreach(($fees ?? collect()) as $fee)
            <option value="{{ $fee->id }}" @selected((string)($feeId ?? request('fee_id')) === (string)$fee->id)>
                {{ $fee->name }}
            </option>
        @endforeach
    </select>

    <button type="submit">Apply Filter</button>
    <a href="{{ route('reports.liquidation') }}" class="btn btn-gold">Reset</a>
</form>

<div class="header">
    <h3>Eastern Visayas State University - Tanauan Campus</h3>
    <h2>SOCIETY OF INFORMATION TECHNOLOGY STUDENTS (SiTES)</h2>
    <p><strong>FINANCIAL COLLECTION, EXPENSE &amp; LIQUIDATION REPORT</strong><br>
    @if(!empty($startYear) || !empty($semester))
        Academic Year: {{ !empty($startYear) ? 'A.Y. ' . $startYear . '-' . ((int)$startYear + 1) : 'All Years' }}
        @if(!empty($semester))
            | Semester: {{ $semester }} ({{ $semester == 1 ? '1st Sem' : ($semester == 2 ? '2nd Sem' : 'Summer') }})
        @endif
    @else
        Academic Year: {{ $activeYear?->name ?? 'N/A' }}
        @if($activeYear?->semester)
            | Semester: {{ $activeYear->semester }}
        @endif
    @endif
    </p>
</div>

<h3>I. Financial Summary (Active Records Only)</h3>
<table class="summary">
    <tr><td><strong>Total Collections</strong></td><td>&#8369;{{ number_format($totalCollected, 2) }}</td></tr>
    <tr><td><strong>Total Expenses</strong></td><td>&#8369;{{ number_format($totalExpenses, 2) }}</td></tr>
    <tr><td><strong>Net Remaining Balance</strong></td><td><strong>&#8369;{{ number_format($remainingFund, 2) }}</strong></td></tr>
</table>

<h3>II. Summary of Collections</h3>
<table class="log">
    <thead>
        <tr>
            <th>Receipt #</th>
            <th>Date</th>
            <th>School ID</th>
            <th>Student Name</th>
            <th>Course/Yr/Sec</th>
            <th>Fee / Event</th>
            <th>Processed By</th>
            <th>Amount Paid</th>
        </tr>
    </thead>
    <tbody>
        @forelse($payments as $p)
            @php
                $pName = $p->student?->last_name
                    ? trim("{$p->student->last_name}, {$p->student->first_name} " . ($p->student->middle_name ? substr($p->student->middle_name, 0, 1) . '.' : '') . " {$p->student->extension}")
                    : ($p->student?->full_name ?? '-');
                $pCourse = $p->student?->course
                    ? trim("{$p->student->course->code} {$p->student->year_level}" . ($p->student->section ? "-{$p->student->section}" : ''))
                    : ($p->student?->course_year_section ?? '-');
            @endphp
            <tr>
                <td>{{ $p->receipt_number }}</td>
                <td>{{ $p->paid_at?->format('Y-m-d') }}</td>
                <td>{{ $p->student?->school_id }}</td>
                <td>{{ $pName }}</td>
                <td>{{ $pCourse }}</td>
                <td>{{ $p->fee?->name }}</td>
                <td>{{ $p->processor?->name ?? 'System' }}</td>
                <td>&#8369;{{ number_format($p->amount_paid, 2) }}</td>
            </tr>
        @empty
            <tr><td colspan="8">No active collection records for the selected filter.</td></tr>
        @endforelse
    </tbody>
</table>

<h3>III. Summary of Expenses</h3>
<table class="log">
    <thead>
        <tr>
            <th>Date</th>
            <th>Expense Title &amp; Particulars</th>
            <th>Fund / Event</th>
            <th>Remarks</th>
            <th>Recorded By</th>
            <th>Amount</th>
        </tr>
    </thead>
    <tbody>
        @forelse($expenses as $e)
            <tr>
                <td>{{ $e->expense_date?->format('Y-m-d') }}</td>
                <td>
                    <strong>{{ $e->title }}</strong>
                    @if(!empty($e->particulars))
                        <ul class="particulars-list">
                            @foreach($e->particulars as $item)
                                <li>{{ $item['item'] ?? '' }} — Qty: {{ $item['qty'] ?? 1 }}@if(!empty($item['unit_cost'])) @ &#8369;{{ number_format((float)$item['unit_cost'], 2) }}@endif</li>
                            @endforeach
                        </ul>
                    @endif
                </td>
                <td>{{ $e->fee?->name ?? 'General Fund' }}</td>
                <td>{{ $e->remarks ?? '-' }}</td>
                <td>{{ $e->recorder?->name ?? 'System' }}</td>
                <td>&#8369;{{ number_format($e->amount, 2) }}</td>
            </tr>
        @empty
            <tr><td colspan="6">No active expense records for the selected filter.</td></tr>
        @endforelse
    </tbody>
</table>

<div class="signatures">
    <div class="sig-box">Prepared by:<br><strong>SiTES Treasurer</strong></div>
    <div class="sig-box">Noted by:<br><strong>SiTES President</strong></div>
    <div class="sig-box">Approved / Audited by:<br><strong>SiTES Adviser / SASO</strong></div>
</div>

</body>
</html>