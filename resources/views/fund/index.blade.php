<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - SiTES Fund System</title>
<style>
:root{
  --navy:#1B2A4A;
  --maroon:#7A1C1C;
  --gold:#E8B93C;
  --ice:#FEF3C7;
  --bg:#F4F6F9;
  --surface:#FFFFFF;
  --text:#1E293B;
  --muted:#64748B;
  --border:#E2E8F0;
  --success:#15803D;
  --warning:#B45309;
  --danger:#B91C1C;
}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Segoe UI',Arial,sans-serif;background:var(--bg);color:var(--text)}
.layout{display:flex;min-height:100vh}

/* Off-Canvas Sidebar & Dimmed Backdrop */
.sidebar{
  width:270px;
  background:var(--navy);
  color:#fff;
  padding:22px 16px;
  position:fixed;
  top:0;
  left:0;
  height:100vh;
  display:flex;
  flex-direction:column;
  z-index:1001;
  transform:translateX(-100%);
  transition:transform .25s ease;
  box-shadow:8px 0 24px rgba(27,42,74,.35);
}
.sidebar.open{transform:translateX(0)}
.sidebar-header{display:flex;align-items:flex-start;justify-content:space-between;gap:8px}
.btn-close-sidebar{
  background:rgba(255,255,255,.12) !important;
  color:#fff !important;
  padding:6px 10px !important;
  border-radius:6px;
  font-size:13px;
  line-height:1;
  flex-shrink:0;
}
.btn-close-sidebar:hover{background:var(--maroon) !important}
.sidebar-backdrop{
  display:none;
  position:fixed;
  inset:0;
  background:rgba(27,42,74,.55);
  backdrop-filter:blur(1px);
  z-index:1000;
}
.sidebar-backdrop.show{display:block}

/* Floating Side Arrow Tab */
.btn-side-arrow{
  position:fixed;
  top:50%;
  left:0;
  transform:translateY(-50%);
  width:34px;
  height:56px;
  padding:0 !important;
  border-radius:0 12px 12px 0 !important;
  background:var(--navy) !important;
  color:var(--gold) !important;
  border:1px solid rgba(255,255,255,.18);
  border-left:none;
  z-index:1002;
  display:flex !important;
  align-items:center;
  justify-content:center;
  font-size:20px;
  font-weight:800;
  box-shadow:4px 0 14px rgba(27,42,74,.25);
  transition:left .25s ease, background .2s ease, width .2s ease;
}
.btn-side-arrow:hover{
  background:var(--maroon) !important;
  color:#fff !important;
  width:38px;
}
.btn-side-arrow.open{
  left:270px;
}

.
d{display:flex;gap:12px;align-items:center;padding-bottom:20px;border-bottom:1px solid rgba(255,255,255,.15)}
.brand-logo{
  width:44px;
  height:44px;
  background:#FFFFFF;
  color:var(--navy);
  font-weight:800;
  font-size:18px;
  display:flex;
  align-items:center;
  justify-content:center;
  border-radius:50%;
  border:2px solid var(--gold);
  box-shadow:0 0 0 2px var(--navy);
  overflow:hidden;
  flex-shrink:0;
}
.brand-logo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    padding: 0;
    display: block;
    transform: scale(1.3);
}


.brand-text{line-height:1.25;min-width:0}
.brand-text strong{display:block;font-size:15px}
.brand-text small{display:block;font-size:12px;opacity:.78;margin-top:2px}
.nav{margin-top:22px;flex:1}
.nav-label{font-size:11px;letter-spacing:1px;text-transform:none;opacity:.65;margin-bottom:10px}
.nav a{display:block;color:#fff;text-decoration:none;padding:11px 12px;border-radius:8px;font-size:14px;margin-bottom:4px;cursor:pointer}
.nav a:hover,.nav a.active{background:var(--maroon);border-left:4px solid var(--gold)}
.sidebar-footer{border-top:1px solid rgba(255,255,255,.15);padding-top:16px}
.sidebar-footer a{color:var(--gold);font-size:12px;text-decoration:none;font-weight:600}
.sidebar-footer p{font-size:11px;opacity:.65;margin-top:8px;line-height:1.5}

.main{margin-left:0;flex:1;width:100%;transition:margin-left .25s ease}
.topbar{background:var(--surface);padding:14px 28px 14px 46px;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid var(--border);flex-wrap:wrap;gap:12px}
.topbar h2{font-size:20px;color:var(--navy)}
.topbar p{font-size:13px;color:var(--muted);margin-top:4px}
.topbar-right{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.user-chip{display:flex;align-items:center;gap:10px;background:var(--bg);border:1px solid var(--border);border-radius:999px;padding:5px 8px 5px 5px}

.user-avatar{
  width:36px;
  height:36px;
  background:#FFFFFF;
  color:var(--navy);
  font-weight:800;
  font-size:14px;
  display:flex;
  align-items:center;
  justify-content:center;
  border-radius:50%;
  border:2px solid var(--gold);
  box-shadow:0 0 0 1.5px var(--navy);
  overflow:hidden;
  flex-shrink:0;
}
.user-avatar img{
  width:100%;
  height:100%;
  object-fit:contain;
  padding:2px;
}

.user-info{line-height:1.2;min-width:0}
.user-info strong{display:block;font-size:13px;color:var(--navy);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:180px}
.user-info span{display:block;font-size:11px;color:var(--muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:180px}
.role-badge{display:inline-block;background:var(--gold);color:var(--navy);font-size:10px;font-weight:800;padding:2px 7px;border-radius:999px;text-transform:none;letter-spacing:.5px;margin-left:4px}
.btn-logout{background:var(--danger);color:#fff;border:none;padding:8px 14px;border-radius:999px;cursor:pointer;font-weight:600;font-size:12px}
.btn-logout:hover{background:var(--navy)}
.content{padding:24px 28px 24px 46px}
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:20px}
.stat{background:var(--surface);padding:20px;border-radius:12px;border-top:4px solid var(--gold);box-shadow:0 2px 8px rgba(27,42,74,.05)}
.stat small{color:var(--muted);font-size:11px;text-transform:none;letter-spacing:.5px}
.stat h3{font-size:24px;margin-top:8px;color:var(--navy)}
.card{background:var(--surface);padding:22px;border-radius:12px;margin-bottom:20px;box-shadow:0 2px 8px rgba(27,42,74,.05);border:1px solid var(--border)}
.card h2{font-size:17px;color:var(--navy);margin-bottom:4px}
.card p.desc{font-size:13px;color:var(--muted);margin-bottom:16px}
.grid-2{display:grid;grid-template-columns:1fr 1fr;gap:20px}
.grid-3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px}
.form-group{margin-bottom:12px}
label{display:block;font-size:13px;font-weight:600;margin-bottom:6px;color:var(--navy)}
input,select,textarea{width:100%;padding:10px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;background:var(--surface);color:var(--text);font-family:inherit}
input[readonly]{background:#F1F5F9;color:#475569;font-weight:600}
input:focus,select:focus,textarea:focus{outline:none;border-color:var(--maroon);box-shadow:0 0 0 3px rgba(232,185,60,.2)}
input[type="checkbox"]{width:auto;margin-right:6px;accent-color:var(--maroon)}
button,.btn{background:var(--maroon);color:#fff !important;border:none;padding:10px 16px;border-radius:8px;font-weight:600;cursor:pointer;font-size:13px;text-decoration:none;display:inline-block}
button:hover,.btn:hover{background:var(--navy) !important;color:#fff !important}
button:disabled{background:#CBD5E1;cursor:not-allowed}
.btn-sm{padding:6px 10px;font-size:12px}
.btn-secondary{background:var(--navy)}
.btn-sky{background:var(--gold);color:var(--navy) !important}
.btn-red{background:var(--danger)}
.btn-green{background:var(--success)}
table{width:100%;border-collapse:collapse;font-size:13px;margin-top:12px}
th{background:var(--navy);color:#fff;text-align:left;padding:11px}
td{padding:11px;border-bottom:1px solid #F1F5F9;vertical-align:top}
.inline-form{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.preview{background:var(--ice);border-left:4px solid var(--gold);padding:10px 12px;border-radius:6px;margin-bottom:12px;font-size:13px;color:var(--navy)}
.badge-paid,.badge-unpaid,.badge-voided,.badge-type{padding:3px 8px;border-radius:999px;font-weight:700;font-size:11px;display:inline-block}
.badge-paid{background:#DCFCE7;color:var(--success)}
.badge-unpaid{background:#FEE2E2;color:var(--danger)}
.badge-voided{background:#FEF3C7;color:var(--warning);text-decoration:line-through}
.badge-type{background:#E0E7FF;color:var(--navy)}
.alert{background:var(--ice);color:var(--navy);border:1px solid var(--gold);padding:12px 16px;border-radius:8px;margin-bottom:18px;font-weight:600}
.error-box{background:#FEE2E2;color:var(--danger);border:1px solid #FECACA;padding:12px 16px;border-radius:8px;margin-bottom:18px}
.empty{text-align:center;padding:28px;color:var(--muted);background:#F8FAFC;border-radius:8px;line-height:1.6}
.flex-between{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:10px}
details summary{cursor:pointer;color:var(--maroon);font-weight:600}
.fee-box{border:1px solid var(--border);background:#F8FAFC;padding:12px;border-radius:8px;margin-bottom:8px}
.view-only-note{background:var(--ice);color:var(--warning);border:1px solid #FDE68A;padding:10px 12px;border-radius:8px;font-size:12px;font-weight:600;margin-top:8px}
.csv-guide{background:#F8FAFC;border:1px dashed #94A3B8;padding:10px 12px;border-radius:8px;font-size:12px;margin-bottom:10px;line-height:1.6}
.csv-guide code{background:#E2E8F0;padding:2px 5px;border-radius:4px;font-size:11px}
.modal-backdrop{display:none;position:fixed;inset:0;background:rgba(27,42,74,.7);z-index:1003;justify-content:center;align-items:center;padding:20px}
.modal-box{background:var(--surface);max-width:560px;width:100%;max-height:85vh;overflow-y:auto;border-radius:12px;padding:26px;border-top:6px solid var(--maroon)}
.modal-box h2{color:var(--navy);margin:0 0 6px}
.modal-box p.meta{font-size:12px;color:var(--muted);margin:0 0 14px}
.terms-content{font-size:13px;line-height:1.7;color:#334155}
.terms-content p{margin:0 0 12px}
.modal-actions{display:flex;gap:10px;margin-top:18px}
.btn-close-modal{background:#E2E8F0 !important;color:var(--navy) !important}
@media(max-width:900px){.stats{grid-template-columns:1fr 1fr}.grid-2,.grid-3{grid-template-columns:1fr}.user-info strong,.user-info span{max-width:100px}}
</style>
</head>
<body>
@php
  $role = auth()->user()->role ?? 'treasurer';
  $isPresident = $role === 'president';
  $isTreasurer = $role === 'treasurer';
  $canManageStudents = in_array($role, ['president', 'treasurer'], true);
  $canTransact = in_array($role, ['treasurer', 'president'], true);
@endphp

<div class="layout">
<div id="sidebarBackdrop" class="sidebar-backdrop" onclick="closeSidebar()"></div>
<button type="button" id="sideArrowBtn" class="btn-side-arrow" onclick="toggleSidebar()" aria-label="Toggle menu" title="Toggle Menu">›</button>

<aside class="sidebar">
  <div class="brand sidebar-header">
    <div style="display:flex;gap:12px;align-items:center;min-width:0;">
      <div class="brand-logo">
        <img src="{{ asset('sites-logo.jpg') }}" alt="SiTES Logo" onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
        <span style="display:none;">S</span>
      </div>
      <div class="brand-text">
        <strong>SiTES Fund System</strong>
        <small>EVSU Tanauan Campus</small>
      </div>
    </div>
    <button type="button" class="btn-close-sidebar" onclick="closeSidebar()" aria-label="Close menu">✕</button>
  </div>
  <nav class="nav">
    <p class="nav-label">Main Menu</p>
    <a class="nav-link active" data-target="section-dashboard">Dashboard</a>
    <a class="nav-link" data-target="section-students">Students</a>
    <a class="nav-link" data-target="section-fees">Fees &amp; Events</a>
    <a class="nav-link" data-target="section-payments">Payments</a>
    <a class="nav-link" data-target="section-expenses">Expenses</a>
    <a class="nav-link" data-target="section-settings">Academic History</a>
  </nav>
  <div class="sidebar-footer">
    <a href="#" onclick="openModal('termsModal', event)">View Terms and Conditions</a>
    <p>SiTES - EVSU Tanauan Campus<br>Fund Collection &amp; Expense Management</p>
  </div>
</aside>

<main class="main">
  <header class="topbar">
    <div>
      <h2>Dashboard Overview</h2>
      <p>
        Active Term:
        <strong>{{ $activeYear?->name ?? 'None yet' }}</strong>
        @if($activeYear?->semester)
          — Semester {{ $activeYear->semester }}
          ({{ $activeYear->semester == 1 ? '1st Sem' : ($activeYear->semester == 2 ? '2nd Sem' : 'Summer') }})
        @endif
      </p>
    </div>
    <div class="topbar-right">
      <form method="GET" action="{{ route('fund.index') }}">
        <select name="academic_year_id" onchange="this.form.submit()" style="width:auto;">
          @forelse($academicYears as $year)
            <option value="{{ $year->id }}" @selected($activeYear && $activeYear->id === $year->id)>
              {{ $year->name }} (Sem {{ $year->semester ?? 1 }}) {{ $year->is_active ? '[Active]' : '' }}
            </option>
          @empty
            <option value="">No Academic Terms</option>
          @endforelse
        </select>
      </form>

      @if($activeYear)
        <a href="{{ route('reports.liquidation', ['academic_year_id' => $activeYear->id]) }}" class="btn btn-sky">Liquidation Report</a>
      @endif

      <div class="user-chip">

        <div class="user-avatar">
          <img src="{{ asset('SITES-LOGO.jpg') }}" alt="SiTES Logo" style="width: 100%; height: 100%; object-fit: cover; object-position: center; display: block; transform: scale(1.25);">
          <span style="display:none;">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
        </div>

        <div class="user-info">
          <strong>{{ auth()->user()->name }} <span class="role-badge">{{ $role }}</span></strong>
          <span>{{ auth()->user()->email }}</span>
        </div>
        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
          @csrf
          <button class="btn-logout">Sign Out</button>
        </form>
      </div>
    </div>
  </header>

  <div class="content">
    @if(session('status'))
      <div class="alert">{{ session('status') }}</div>
    @endif
    @if($errors->any())
      <div class="error-box">
        <ul style="margin:0;padding-left:18px;">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    @if($role === 'auditor')
      <div class="alert">Logged in as <strong>Auditor</strong> (Read-Only Monitoring Mode). You can verify all payments, receipts, expenses, and liquidation reports.</div>
    @endif

    <!-- DASHBOARD STATS -->
    <div id="section-dashboard" class="page-section">
      <div class="stats">
        <div class="stat"><small>Total Collected (Active)</small><h3>₱{{ number_format($totalCollected ?? 0, 2) }}</h3></div>
        <div class="stat" style="border-top-color:var(--danger);"><small>Total Expenses (Active)</small><h3>₱{{ number_format($totalExpenses ?? 0, 2) }}</h3></div>
        <div class="stat" style="border-top-color:var(--success);"><small>Remaining Net Balance</small><h3>₱{{ number_format($remainingFund ?? 0, 2) }}</h3></div>
        <div class="stat" style="border-top-color:var(--maroon);"><small>Master Student List</small><h3>{{ $students->count() }}</h3></div>
      </div>
    </div>

    <!-- 1. SYSTEM SETTINGS (ACADEMIC YEAR, SEMESTER & COURSES) -->
    <div id="section-settings" class="page-section">
      <div class="grid-2">
        <div class="card">
          <h2>Academic Year &amp; Semester Setup</h2>
          <p class="desc">Configure Start Year (End Year auto-calculates as Start + 1) and numerical Semester (1, 2, 3).</p>

          @if($isPresident)
            <form method="POST" action="{{ route('academic-years.store') }}">
              @csrf
              <div class="grid-2" style="margin-bottom:0;">
                <div class="form-group">
                  <label>Start Year</label>
                  <input type="number" name="start_year" id="startYearInput" value="{{ date('Y') }}" min="2000" max="2100" required>
                </div>
                <div class="form-group">
                  <label>End Year (Auto: Start + 1)</label>
                  <input type="number" id="endYearInput" value="{{ date('Y') + 1 }}" readonly>
                </div>
              </div>

              <div class="form-group">
                <label>Semester (Numerical Format)</label>
                <select name="semester" required>
                  <option value="1">1 — 1st Semester</option>
                  <option value="2">2 — 2nd Semester</option>
                  <option value="3">3 — Summer</option>
                </select>
              </div>

              <div class="form-group">
                <label>Retain Constant Fees From Prior Term (Optional)</label>
                <select name="source_year_id">
                  <option value="">-- All active constant fees --</option>
                  @foreach($academicYears as $year)
                    <option value="{{ $year->id }}">{{ $year->name }} (Sem {{ $year->semester ?? 1 }})</option>
                  @endforeach
                </select>
              </div>

              <div class="form-group">
                <label><input type="checkbox" name="retain_constant_fees" value="1" checked> Retain constant/annual fees for this new term</label><br>
                <label><input type="checkbox" name="set_active" value="1" checked> Set immediately as Active Term</label>
              </div>

              <button type="submit">Save Academic Term</button>
            </form>

            @if($academicYears->isNotEmpty())
              <hr style="border:0;border-top:1px solid var(--border);margin:16px 0;">
              <h3 style="font-size:14px;color:var(--navy);margin-bottom:8px;">Configured Terms</h3>
              @foreach($academicYears as $year)
                <div class="fee-box flex-between">
                  <div>
                    <strong>{{ $year->name }}</strong> — Semester {{ $year->semester ?? 1 }}
                    @if($year->is_active) <span class="badge-paid">ACTIVE</span> @endif
                  </div>
                  <div class="inline-form">
                    @if(!$year->is_active)
                      <form method="POST" action="{{ route('academic-years.activate', $year) }}">
                        @csrf
                        <button class="btn-sm btn-secondary">Set Active</button>
                      </form>
                      <form method="POST" action="{{ route('academic-years.destroy', $year) }}" onsubmit="return confirm('Delete {{ $year->name }}?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn-sm btn-red">Delete</button>
                      </form>
                    @endif
                  </div>
                </div>
              @endforeach
            @endif
          @else
            <div class="view-only-note">President (Admin) Only — Only the President can configure Academic Years, Semesters, and Courses.</div>
          @endif
        </div>

        <div class="card">
          <h2>Course &amp; Year Level Configuration</h2>
          <p class="desc">Define degree programs and maximum years (e.g., 4 or 5 years) to dynamically populate year-level dropdowns.</p>

          @if($isPresident)
            <form method="POST" action="{{ route('courses.store') }}">
              @csrf
              <div class="form-group">
                <label>Course Code</label>
                <input type="text" name="code" placeholder="e.g., BSIT" required>
              </div>
              <div class="form-group">
                <label>Course Description</label>
                <input type="text" name="name" placeholder="e.g., BS in Information Technology" required>
              </div>
              <div class="form-group">
                <label>Number of Years</label>
                <select name="max_years" required>
                  <option value="4" selected>4 Years</option>
                  <option value="5">5 Years</option>
                  <option value="2">2 Years (Associate)</option>
                  <option value="3">3 Years</option>
                </select>
              </div>
              <button type="submit" class="btn-secondary">Save Course Configuration</button>
            </form>
          @endif

          @if(isset($courses) && $courses->isNotEmpty())
            <hr style="border:0;border-top:1px solid var(--border);margin:16px 0;">
            <h3 style="font-size:14px;color:var(--navy);margin-bottom:8px;">Configured Courses</h3>
            @foreach($courses as $c)
              <div class="fee-box flex-between">
                <span><strong>{{ $c->code }}</strong> — {{ $c->name }}</span>
                <span class="badge-type">{{ $c->max_years }} Years</span>
              </div>
            @endforeach
          @endif
        </div>
      </div>
    </div>

    <!-- 2. STUDENTS (MASTER DATABASE + SPLIT NAMES + CSV GUIDE) -->
    <div id="section-students" class="page-section">
      <div class="grid-2">
        <div class="card">
          <h2>Register / Update Student Master Record</h2>
          <p class="desc">Records are stored once in the master list and updated per term (no duplicate copies across semesters).</p>

          @if($canManageStudents)
            <form method="POST" action="{{ route('students.store') }}">
              @csrf
              <div class="form-group">
                <label>School ID</label>
                <input type="text" name="school_id" placeholder="e.g., 2024-35966" required>
              </div>

              <div class="grid-2" style="margin-bottom:0;">
                <div class="form-group">
                  <label>Last Name *</label>
                  <input type="text" name="last_name" placeholder="e.g., Espelita" required>
                </div>
                <div class="form-group">
                  <label>First Name *</label>
                  <input type="text" name="first_name" placeholder="e.g., Anjie" required>
                </div>
              </div>

              <div class="grid-2" style="margin-bottom:0;">
                <div class="form-group">
                  <label>Middle Name (Optional)</label>
                  <input type="text" name="middle_name" placeholder="e.g., M.">
                </div>
                <div class="form-group">
                  <label>Extension (Optional)</label>
                  <input type="text" name="extension" placeholder="e.g., Jr., III">
                </div>
              </div>

              <div class="grid-3" style="margin-bottom:0;">
                <div class="form-group">
                  <label>Course</label>
                  <select name="course_id" id="regCourseSelect">
                    <option value="" data-max-years="4">-- Select --</option>
                    @foreach(($courses ?? collect()) as $course)
                      <option value="{{ $course->id }}" data-max-years="{{ $course->max_years }}">{{ $course->code }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="form-group">
                  <label>Year Level *</label>
                  <select name="year_level" id="regYearLevelSelect" required>
                    <option value="1">1st Year</option>
                    <option value="2">2nd Year</option>
                    <option value="3">3rd Year</option>
                    <option value="4">4th Year</option>
                  </select>
                </div>
                <div class="form-group">
                  <label>Section</label>
                  <input type="text" name="section" placeholder="e.g., B">
                </div>
              </div>

              <div class="form-group">
                <label>Email (For E-Receipt &amp; Student Portal)</label>
                <input type="email" name="email" placeholder="student@evsu.edu.ph">
              </div>

              <button type="submit">Save Student Record</button>
            </form>
          @else
            <div class="view-only-note">View Only — Only the President or Treasurer can register or update student records.</div>
          @endif
        </div>

        <div class="card">
          <h2>Bulk Import Students via CSV</h2>
          <p class="desc">Upload enrolled students using the required column sequence below.</p>

          @if($canManageStudents)
            <div class="csv-guide">
              <strong>Required CSV Column Order (Header Row):</strong><br>
              <code>school_id, last_name, first_name, middle_name, extension, course_code, year_level, section, email</code><br>
              <small style="color:var(--muted);">Example: <code>2024-35966, Espelita, Anjie, M, , BSIT, 3, B, espelitaanjie@gmail.com</code></small>
            </div>

            <form method="POST" action="{{ route('students.import') }}" enctype="multipart/form-data">
              @csrf
              <div class="form-group">
                <label>Select CSV File</label>
                <input type="file" name="csv_file" accept=".csv,.txt" required>
              </div>
              <div class="inline-form">
                <button type="submit" class="btn-secondary">Upload &amp; Import CSV</button>
                <a href="{{ route('students.template') }}" class="btn btn-sky">Download CSV Template</a>
              </div>
            </form>
          @else
            <div class="view-only-note">View Only — Bulk CSV import is restricted to officers.</div>
          @endif
        </div>
      </div>

      <div class="card">
        <div class="flex-between">
          <h2>Student Master List &amp; Payment Status (Sorted by Last Name)</h2>
          @if($activeYear && $fees->isNotEmpty())
            <form method="GET" action="{{ route('fund.index') }}" class="inline-form">
              <input type="hidden" name="academic_year_id" value="{{ $activeYear->id }}">
              <label style="margin:0;">Track Fee:</label>
              <select name="status_fee_id" onchange="this.form.submit()" style="width:auto;">
                @foreach($fees as $fee)
                  <option value="{{ $fee->id }}" @selected($selectedFeeId === $fee->id)>
                    {{ $fee->name }} (₱{{ number_format($fee->amount, 2) }})
                  </option>
                @endforeach
              </select>
            </form>
          @endif
        </div>

        <table>
          <thead>
            <tr>
              <th>School ID</th>
              <th>Name (Last, First M. Ext)</th>
              <th>Course/Yr/Sec</th>
              <th>Email</th>
              <th>Amount Paid</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($students as $student)
              @php
                $feeTarget = (float) ($selectedFee?->amount ?? 0);
                $activeStudentPayments = $student->payments
                    ->where('academic_year_id', $activeYear?->id)
                    ->where('status', 'active');
                $paidForSelected = $selectedFeeId
                    ? (float) $activeStudentPayments->where('fee_id', $selectedFeeId)->sum('amount_paid')
                    : (float) $activeStudentPayments->sum('amount_paid');
                $displayName = $student->last_name
                    ? trim("{$student->last_name}, {$student->first_name} " . ($student->middle_name ? substr($student->middle_name, 0, 1) . '.' : '') . " {$student->extension}")
                    : $student->full_name;
              @endphp
              <tr>
                <td>{{ $student->school_id }}</td>
                <td><strong>{{ $displayName }}</strong></td>
                <td>{{ $student->course?->code ?? '' }} {{ $student->year_level }}{{ $student->section ? '-'.$student->section : '' }}</td>
                <td>{{ $student->email ?? '-' }}</td>
                <td>₱{{ number_format($paidForSelected, 2) }}</td>
                <td>
                  @if($selectedFee && $paidForSelected >= $feeTarget && $feeTarget > 0)
                    <span class="badge-paid">PAID (FULL)</span>
                  @else
                    <span class="badge-unpaid">UNPAID</span>
                  @endif
                </td>
                <td>
                  @if($canManageStudents)
                    <details>
                      <summary>Edit</summary>
                      <form method="POST" action="{{ route('students.update', $student) }}" style="margin-top:6px;">
                        @csrf
                        @method('PUT')
                        <input type="text" name="school_id" value="{{ $student->school_id }}" style="margin-bottom:4px;" required>
                        <input type="text" name="last_name" value="{{ $student->last_name }}" placeholder="Last Name" style="margin-bottom:4px;" required>
                        <input type="text" name="first_name" value="{{ $student->first_name }}" placeholder="First Name" style="margin-bottom:4px;" required>
                        <input type="text" name="middle_name" value="{{ $student->middle_name }}" placeholder="Middle Name" style="margin-bottom:4px;">
                        <input type="text" name="extension" value="{{ $student->extension }}" placeholder="Extension" style="margin-bottom:4px;">
                        <input type="number" name="year_level" value="{{ $student->year_level ?? 1 }}" min="1" max="6" style="margin-bottom:4px;" required>
                        <input type="text" name="section" value="{{ $student->section }}" placeholder="Section" style="margin-bottom:4px;">
                        <input type="email" name="email" value="{{ $student->email }}" placeholder="Email" style="margin-bottom:4px;">
                        <button class="btn-sm btn-secondary">Save</button>
                      </form>
                    </details>
                  @else
                    <span style="color:var(--muted);font-size:12px;">View Only</span>
                  @endif
                </td>
              </tr>
            @empty
              <tr><td colspan="7">No students in master list yet.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <!-- 3. FEES & EVENTS (CONSTANT VS UNPLANNED + REACTIVATION) -->
    <div id="section-fees" class="page-section">
      <div class="card">
        <h2>Fees &amp; Events Management</h2>
        <p class="desc">Categorize fees as <strong>Constant / Annual</strong> (recurring dues) or <strong>Unplanned / Event</strong> (e.g., Expo 2.0, Foundation Day). Past unplanned fees can be reactivated anytime.</p>

        @if($isPresident)
          <form method="POST" action="{{ route('fees.store') }}">
            @csrf
            <input type="hidden" name="academic_year_id" value="{{ $activeYear?->id }}">
            <div class="grid-3" style="margin-bottom:0;">
              <div class="form-group">
                <label>Fee / Event Name</label>
                <input type="text" name="name" placeholder="e.g., SiTES Membership Fee / Expo 2.0" required>
              </div>
              <div class="form-group">
                <label>Category Type</label>
                <select name="fee_type" required>
                  <option value="constant">Constant / Annual Fee</option>
                  <option value="unplanned">Unplanned / Event Fee</option>
                </select>
              </div>
              <div class="form-group">
                <label>Full Payment Amount (₱)</label>
                <input type="number" step="0.01" min="0.01" name="amount" required>
              </div>
            </div>
            <button type="submit">Add Fee / Event</button>
          </form>
        @else
          <div class="view-only-note">President (Admin) Only — Only the President can create, edit, or reactivate fees and events.</div>
        @endif

        @if(isset($allFees) && $allFees->isNotEmpty())
          <hr style="border:0;border-top:1px solid var(--border);margin:16px 0;">
          <h3 style="font-size:14px;color:var(--navy);margin-bottom:8px;">All Configured Fees &amp; Events</h3>
          @foreach($allFees as $fee)
            <div class="fee-box flex-between">
              <div>
                <strong>{{ $fee->name }}</strong> — ₱{{ number_format($fee->amount, 2) }}
                <span class="badge-type">{{ ($fee->fee_type ?? ($fee->is_constant ? 'constant' : 'unplanned')) === 'constant' ? 'Constant / Annual' : 'Unplanned / Event' }}</span>
                @if($fee->is_active ?? true)
                  <span class="badge-paid">Active</span>
                @else
                  <span class="badge-voided">Inactive / Archived</span>
                @endif
              </div>

              @if($isPresident)
                <div class="inline-form">
                  <form method="POST" action="{{ route('fees.toggle', $fee) }}">
                    @csrf
                    <button class="btn-sm {{ ($fee->is_active ?? true) ? 'btn-secondary' : 'btn-green' }}">
                      {{ ($fee->is_active ?? true) ? 'Deactivate' : 'Reactivate Fee' }}
                    </button>
                  </form>
                </div>
              @endif
            </div>
          @endforeach
        @endif
      </div>
    </div>

    <!-- 4. PAYMENTS (FULL PAYMENT ONLY + VOID WITH REASON + AUDIT TRAIL) -->
    <div id="section-payments" class="page-section">
      @if($activeYear)
        <div class="card">
          <h2>Record Full Payment</h2>
          <p class="desc">Full payment only. Amount is automatically locked to the selected fee and cannot be edited once saved.</p>

          @if($canTransact)
            <div class="form-group">
              <label>Search Student by School ID or Name</label>
              <input type="text" id="schoolIdLookup" placeholder="Type School ID or Last Name...">
            </div>

            <div class="preview">
              <strong>Auto-Displayed Student Info:</strong><br>
              <span id="previewName">No student selected yet.</span><br>
              <small id="previewDetails">Type a School ID above or choose from the list.</small>
            </div>

            <form method="POST" action="{{ route('payments.store') }}">
              @csrf
              <input type="hidden" name="academic_year_id" value="{{ $activeYear->id }}">

              <div class="form-group">
                <label>Student</label>
                <select name="student_id" id="studentSelect" required>
                  <option value="">-- Select Student --</option>
                  @foreach($students as $student)
                    @php
                      $sName = $student->last_name ? "{$student->last_name}, {$student->first_name}" : $student->full_name;
                    @endphp
                    <option value="{{ $student->id }}"
                            data-school-id="{{ strtolower($student->school_id) }}"
                            data-raw-id="{{ $student->school_id }}"
                            data-name="{{ $sName }}"
                            data-course="{{ $student->course?->code ?? '' }} {{ $student->year_level }}{{ $student->section ? '-'.$student->section : '' }}"
                            data-email="{{ $student->email ?? 'No email' }}">
                      [{{ $student->school_id }}] {{ $sName }}
                    </option>
                  @endforeach
                </select>
              </div>

              <div class="form-group">
                <label>Active Fee / Event</label>
                <select name="fee_id" id="feeSelect" required>
                  <option value="">-- Select Fee --</option>
                  @foreach($fees as $fee)
                    <option value="{{ $fee->id }}" data-amount="{{ number_format($fee->amount, 2, '.', '') }}">
                      {{ $fee->name }} — ₱{{ number_format($fee->amount, 2) }}
                    </option>
                  @endforeach
                </select>
              </div>

              <div class="form-group">
                <label>Full Payment Amount (₱) — Locked</label>
                <input type="text" id="amountPaidInput" placeholder="Select a fee to lock amount" readonly required>
              </div>

              <button type="submit">Record Full Payment &amp; Generate Receipt</button>
            </form>
          @else
            <div class="view-only-note">View Only — Only the Treasurer can record or void payments.</div>
          @endif
        </div>

        <div class="card">
          <h2>Payments Log &amp; Audit Trail</h2>
          <table>
            <thead>
              <tr>
                <th>Receipt #</th>
                <th>Student</th>
                <th>Fee / Event</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Processed By</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($payments as $payment)
                <tr>
                  <td><strong>{{ $payment->receipt_number }}</strong><br><small style="color:var(--muted);">{{ $payment->paid_at?->format('Y-m-d H:i') }}</small></td>
                  <td>{{ $payment->student?->school_id }}<br>{{ $payment->student?->full_name }}</td>
                  <td>{{ $payment->fee?->name }}</td>
                  <td>₱{{ number_format($payment->amount_paid, 2) }}</td>
                  <td>
                    @if(($payment->status ?? 'active') === 'voided')
                      <span class="badge-voided">VOIDED</span>
                      @if($payment->void_reason)
                        <br><small style="color:var(--danger);">Reason: {{ $payment->void_reason }}</small>
                      @endif
                    @else
                      <span class="badge-paid">ACTIVE</span>
                    @endif
                  </td>
                  <td>
                    {{ $payment->processor?->name ?? 'System' }}
                    @if($payment->voider)
                      <br><small style="color:var(--muted);">Voided by: {{ $payment->voider->name }}</small>
                    @endif
                  </td>
                  <td class="inline-form">
                    <a href="{{ route('payments.receipt', $payment) }}" class="btn btn-sm">Receipt</a>
                    @if($canTransact && ($payment->status ?? 'active') === 'active')
                      <button type="button" class="btn-sm btn-red"
                              onclick="openVoidModal('{{ route('payments.void', $payment) }}', '{{ $payment->receipt_number }}')">
                        Void
                      </button>
                    @endif
                  </td>
                </tr>
              @empty
                <tr><td colspan="7">No payments recorded for this term yet.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      @else
        <div class="card"><div class="empty">Activate an Academic Year &amp; Semester first to record payments.</div></div>
      @endif
    </div>

    <!-- 5. EXPENSES (LINKED TO EVENT/FEE OR GENERAL FUND + ITEMIZED PARTICULARS) -->
    <div id="section-expenses" class="page-section">
      @if($activeYear)
        <div class="card">
          <h2>Record Organizational Expense</h2>
          <p class="desc">Log expenses linked to a specific Event/Fee or General Fund, including itemized particulars.</p>

          @if($canTransact)
            <form method="POST" action="{{ route('expenses.store') }}" enctype="multipart/form-data">
              @csrf
              <input type="hidden" name="academic_year_id" value="{{ $activeYear->id }}">

              <div class="grid-2" style="margin-bottom:0;">
                <div class="form-group">
                  <label>Expense Title</label>
                  <input type="text" name="title" placeholder="e.g., Expo 2.0 Tarpaulin & Supplies" required>
                </div>
                <div class="form-group">
                  <label>Charge to Event / Fee (or General Fund)</label>
                  <select name="fee_id">
                    <option value="">General Fund (All Collected Dues)</option>
                    @foreach(($allFees ?? ($fees ?? collect())) as $fee)
                      <option value="{{ $fee->id }}">{{ $fee->name }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="form-group">
                  <label>Category (Optional)</label>
                  <input type="text" name="category" placeholder="e.g., Supplies, Transportation">
                </div>
                <div class="form-group">
                  <label>Expense Date</label>
                  <input type="date" name="expense_date" value="{{ date('Y-m-d') }}" required>
                </div>
              </div>

              <div class="form-group">
                <label>Itemized Particulars (Item Purchased &amp; Quantity)</label>
                <div id="particularsList">
                  <div class="grid-3" style="margin-bottom:6px;">
                    <input type="text" name="particulars[0][item]" placeholder="Item description (e.g., Tarpaulin 4x6)">
                    <input type="number" name="particulars[0][qty]" placeholder="Qty (e.g., 2)" min="1">
                    <input type="number" step="0.01" name="particulars[0][unit_cost]" placeholder="Unit Cost (₱)">
                  </div>
                </div>
                <button type="button" class="btn-sm btn-secondary" onclick="addParticularRow()">+ Add Item Row</button>
              </div>

              <div class="grid-3" style="margin-bottom:0;">
                <div class="form-group">
                  <label>Total Expense Amount (₱)</label>
                  <input type="number" step="0.01" min="0.01" name="amount" required>
                </div>
                <div class="form-group">
                  <label>Receipt File (JPG, PNG, PDF - max 5MB)</label>
                  <input type="file" name="receipt" accept=".jpg,.jpeg,.png,.pdf">
                </div>
                <div class="form-group">
                  <label>Remarks / Notes</label>
                  <input type="text" name="remarks" placeholder="Official receipt # or notes">
                </div>
              </div>

              <button type="submit">Save Expense</button>
            </form>
          @else
            <div class="view-only-note">View Only — Only the Treasurer can log expenses.</div>
          @endif
        </div>

        <div class="card">
          <h2>Expenses Log &amp; Audit Trail</h2>
          <table>
            <thead>
              <tr>
                <th>Date</th>
                <th>Title &amp; Particulars</th>
                <th>Fund / Event</th>
                <th>Amount</th>
                <th>Receipt</th>
                <th>Recorded By</th>
                <th>Status / Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse($expenses as $expense)
                <tr>
                  <td>{{ $expense->expense_date?->format('Y-m-d') }}</td>
                  <td>
                    <strong>{{ $expense->title }}</strong>
                    @if(!empty($expense->particulars))
                      <ul style="margin:4px 0 0 16px;font-size:12px;color:var(--muted);">
                        @foreach($expense->particulars as $p)
                          <li>{{ $p['item'] ?? '' }} (Qty: {{ $p['qty'] ?? 1 }})</li>
                        @endforeach
                      </ul>
                    @endif
                    @if($expense->remarks)
                      <br><small style="color:var(--muted);">Note: {{ $expense->remarks }}</small>
                    @endif
                  </td>
                  <td>{{ $expense->fee?->name ?? 'General Fund' }}</td>
                  <td>₱{{ number_format($expense->amount, 2) }}</td>
                  <td>
                    @if($expense->receipt_path)
                      <a href="{{ asset('storage/' . $expense->receipt_path) }}" target="_blank">View File</a>
                    @else
                      None
                    @endif
                  </td>
                  <td>{{ $expense->recorder?->name ?? 'System' }}</td>
                  <td>
                    @if(($expense->status ?? 'active') === 'voided')
                      <span class="badge-voided">VOIDED</span>
                    @elseif($canTransact)
                      <form method="POST" action="{{ route('expenses.destroy', $expense) }}" onsubmit="return confirm('Void this expense record?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn-sm btn-red">Void</button>
                      </form>
                    @else
                      <span class="badge-paid">ACTIVE</span>
                    @endif
                  </td>
                </tr>
              @empty
                <tr><td colspan="7">No expenses recorded for this term yet.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      @else
        <div class="card"><div class="empty">Activate an Academic Year &amp; Semester first to log expenses.</div></div>
      @endif
    </div>
  </div>
</main>
</div>

<!-- VOID PAYMENT MODAL (REASON REQUIRED) -->
<div id="voidModal" class="modal-backdrop">
  <div class="modal-box">
    <h2>Void Payment Record</h2>
    <p class="meta">Receipt #: <strong id="voidReceiptLabel"></strong> — Deleting payments is prohibited to preserve the audit trail.</p>
    <form method="POST" id="voidPaymentForm" action="">
      @csrf
      <div class="form-group">
        <label>Reason / Remarks for Voiding (Required)</label>
        <textarea name="void_reason" rows="3" placeholder="e.g., Wrong fee selected by encoder; re-issued under new receipt." required></textarea>
      </div>
      <div class="modal-actions">
        <button type="submit" class="btn-red">Confirm Void Payment</button>
        <button type="button" class="btn-close-modal" onclick="closeModal('voidModal')">Cancel</button>
      </div>
    </form>
  </div>
</div>

<!-- TERMS AND CONDITIONS MODAL -->
<div id="termsModal" class="modal-backdrop">
  <div class="modal-box">
    <h2>Terms and Conditions</h2>
    <p class="meta">SiTES Fund System - EVSU Tanauan Campus | Updated: December 2026</p>
    <div class="terms-content">
      <p><strong>1. Purpose</strong><br>Used exclusively for managing SiTES funds, recording full payments, tracking balances, logging itemized expenses, and generating liquidation reports.</p>
      <p><strong>2. Roles &amp; Accountability</strong><br>President (Admin) configures academic terms, courses, and fees. Treasurer records payments, issues receipts, and logs expenses. Auditor holds read-only verification access. Every transaction logs the processing officer.</p>
      <p><strong>3. Payment &amp; Void Policy</strong><br>Only full payments are accepted. Saved payment records cannot be edited or deleted; erroneous entries must be voided with an official remark.</p>
      <p><strong>4. Data Privacy</strong><br>Student records are protected in accordance with the Data Privacy Act of 2012 (RA 10173).</p>
    </div>
    <div class="modal-actions">
      <button type="button" onclick="closeModal('termsModal')">I Understand</button>
      <button type="button" class="btn-close-modal" onclick="closeModal('termsModal')">Close</button>
    </div>
  </div>
</div>

<script>
function openModal(id, e){ if(e) e.preventDefault(); document.getElementById(id).style.display='flex'; }
function closeModal(id){ document.getElementById(id).style.display='none'; }

function openVoidModal(actionUrl, receiptNo) {
  document.getElementById('voidPaymentForm').action = actionUrl;
  document.getElementById('voidReceiptLabel').textContent = receiptNo;
  openModal('voidModal');
}

document.querySelectorAll('.modal-backdrop').forEach(function(modal){
  modal.addEventListener('click', function(e){ if(e.target === this) this.style.display = 'none'; });
});

// Off-canvas Sidebar, Floating Side Arrow & Dimmed Backdrop Controls
const sidebarEl = document.querySelector('.sidebar');
const backdropEl = document.getElementById('sidebarBackdrop');
const sideArrowBtn = document.getElementById('sideArrowBtn');

function openSidebar() {
  if (sidebarEl) sidebarEl.classList.add('open');
  if (backdropEl) backdropEl.classList.add('show');
  if (sideArrowBtn) {
    sideArrowBtn.classList.add('open');
    sideArrowBtn.textContent = '‹';
  }
}

function closeSidebar() {
  if (sidebarEl) sidebarEl.classList.remove('open');
  if (backdropEl) backdropEl.classList.remove('show');
  if (sideArrowBtn) {
    sideArrowBtn.classList.remove('open');
    sideArrowBtn.textContent = '›';
  }
}

function toggleSidebar() {
  if (!sidebarEl) return;
  if (sidebarEl.classList.contains('open')) closeSidebar();
  else openSidebar();
}

function showPageSection(targetId) {
  document.querySelectorAll('.page-section').forEach(function(sec) {
    sec.style.display = 'none';
  });
  const activeSec = document.getElementById(targetId || 'section-dashboard');
  if (activeSec) activeSec.style.display = 'block';
}

// Show Dashboard section initially
showPageSection('section-dashboard');

// Sidebar navigation: switch section and close off-canvas menu
document.querySelectorAll('.nav-link').forEach(function(link) {
  link.addEventListener('click', function(e) {
    e.preventDefault();
    document.querySelectorAll('.nav-link').forEach(function(l) {
      l.classList.remove('active');
    });
    this.classList.add('active');
    showPageSection(this.dataset.target);
    closeSidebar();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
});

document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') closeSidebar();
});

// Auto-increment End Year = Start Year + 1
const startYearInput = document.getElementById('startYearInput');
const endYearInput = document.getElementById('endYearInput');
if (startYearInput && endYearInput) {
  startYearInput.addEventListener('input', function() {
    const val = parseInt(this.value, 10);
    endYearInput.value = Number.isInteger(val) ? val + 1 : '';
  });
}

// Dynamic Year Level dropdown based on Course max_years
const regCourseSelect = document.getElementById('regCourseSelect');
const regYearLevelSelect = document.getElementById('regYearLevelSelect');
if (regCourseSelect && regYearLevelSelect) {
  regCourseSelect.addEventListener('change', function() {
    const selected = this.options[this.selectedIndex];
    const maxYears = parseInt(selected?.dataset?.maxYears || '4', 10);
    regYearLevelSelect.innerHTML = '';
    for (let y = 1; y <= maxYears; y++) {
      const opt = document.createElement('option');
      opt.value = y;
      opt.textContent = y + (y === 1 ? 'st' : (y === 2 ? 'nd' : (y === 3 ? 'rd' : 'th'))) + ' Year';
      regYearLevelSelect.appendChild(opt);
    }
  });
}

// Student lookup & locked fee amount preview
const lookupInput = document.getElementById('schoolIdLookup');
const studentSelect = document.getElementById('studentSelect');
const feeSelect = document.getElementById('feeSelect');
const amountPaidInput = document.getElementById('amountPaidInput');
const previewName = document.getElementById('previewName');
const previewDetails = document.getElementById('previewDetails');

function updateStudentPreview() {
  if (!studentSelect || !previewName || !previewDetails) return;
  const selected = studentSelect.options[studentSelect.selectedIndex];
  if (selected && selected.value) {
    previewName.textContent = selected.dataset.name + ' (' + selected.dataset.rawId + ')';
    previewDetails.textContent = selected.dataset.course + ' - ' + selected.dataset.email;
  } else {
    previewName.textContent = 'No student selected yet.';
    previewDetails.textContent = 'Type a School ID above or choose from the list.';
  }
}

if (lookupInput && studentSelect) {
  lookupInput.addEventListener('input', function() {
    const query = this.value.trim().toLowerCase();
    let firstMatch = null;
    Array.from(studentSelect.options).forEach(function(option, index) {
      if (index === 0) return;
      const schoolId = option.dataset.schoolId || '';
      const text = option.text.toLowerCase();
      const matches = !query || schoolId.includes(query) || text.includes(query);
      option.hidden = !matches;
      if (matches && !firstMatch) firstMatch = option;
    });
    if (query && firstMatch) studentSelect.value = firstMatch.value;
    else if (!query) studentSelect.value = '';
    updateStudentPreview();
  });
  studentSelect.addEventListener('change', updateStudentPreview);
}

if (feeSelect && amountPaidInput) {
  feeSelect.addEventListener('change', function() {
    const selected = this.options[this.selectedIndex];
    amountPaidInput.value = (selected && selected.dataset.amount) ? '₱' + selected.dataset.amount : '';
  });
}

// Dynamic Itemized Particulars row adder
let particularIdx = 1;
function addParticularRow() {
  const container = document.getElementById('particularsList');
  if (!container) return;
  const row = document.createElement('div');
  row.className = 'grid-3';
  row.style.marginBottom = '6px';
  row.innerHTML = `
    <input type="text" name="particulars[${particularIdx}][item]" placeholder="Item description">
    <input type="number" name="particulars[${particularIdx}][qty]" placeholder="Qty" min="1">
    <input type="number" step="0.01" name="particulars[${particularIdx}][unit_cost]" placeholder="Unit Cost (₱)">
  `;
  container.appendChild(row);
  particularIdx++;
}
</script>
</body>
</html>