<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - SiTES Fund System</title>
    <link rel="icon" type="image/png" href="{{ asset('sites-logo.jpg') }}">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Arial, sans-serif; }
        body { min-height: 100vh; background: linear-gradient(180deg, #0f2a5a 0%, #1a3a7a 50%, #0f2a5a 100%); padding: 24px 16px 40px; }
        .wrap { max-width: 900px; margin: 0 auto; }
        .header { background: linear-gradient(180deg, #B23A2A 0%, #8A2418 55%, #6E1A10 100%); text-align: center; padding: 24px 20px 18px; border-bottom: 4px solid #d4a017; border-radius: 16px 16px 0 0; display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        .header-left { text-align: left; }
        .logo-img { width: 60px; height: 60px; object-fit: cover; border-radius: 50%; border: 2px solid #d4a017; background: #fff; flex-shrink: 0; }
        .header-title-wrap { display: flex; align-items: center; gap: 14px; }
        .sites-title { font-size: 26px; font-weight: 900; letter-spacing: -0.5px; text-shadow: 0 2px 8px rgba(0,0,0,0.4); line-height: 1.1; }
        .t-blue { color: #4DB8FF; }
        .t-yellow { color: #FFC107; }
        .header p { color: #fff; font-size: 12px; font-weight: 600; margin-top: 4px; }
        .header span { color: #F5C6C0; font-size: 11px; }
        .header-actions { display: flex; align-items: center; gap: 10px; flex-shrink: 0; }
        .logout-btn { background: #fff; color: #8A2418; border: none; padding: 9px 16px; border-radius: 8px; font-weight: 700; font-size: 13px; cursor: pointer; white-space: nowrap; }
        .profile-wrap { position: relative; }
        .profile-btn { display: flex; align-items: center; gap: 10px; background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.35); color: #fff; padding: 5px 12px 5px 5px; border-radius: 50px; cursor: pointer; }
        .profile-avatar { width: 32px; height: 32px; background: #FFC107; color: #7a1f1f; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 12px; flex-shrink: 0; }
        .profile-name { text-align: left; line-height: 1.2; }
        .profile-name b { display: block; font-size: 12px; font-weight: 800; max-width: 130px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .profile-name small { display: block; font-size: 10px; color: #F5C6C0; }
        .profile-menu { display: none; position: absolute; right: 0; top: 50px; width: 230px; background: #fff; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.25); overflow: hidden; z-index: 100; text-align: left; }
        .profile-menu.show { display: block; }
        .profile-menu-head { padding: 14px 16px; border-bottom: 1px solid #eee; }
        .profile-menu-head b { font-size: 14px; color: #333; display: block; }
        .profile-menu-head small { font-size: 12px; color: #888; display: block; margin-top: 2px; }
        .profile-menu a { display: block; padding: 12px 16px; font-size: 13px; color: #333; text-decoration: none; border-bottom: 1px solid #eee; }
        .profile-menu a:hover { background: #fdf2f2; }
        .card { background: #fff; border-radius: 0 0 16px 16px; padding: 26px 28px; box-shadow: 0 20px 50px rgba(0,0,0,0.3); }
        .section-title { text-align: center; font-size: 13px; font-weight: 800; letter-spacing: 2px; color: #333; margin-bottom: 20px; display: flex; align-items: center; gap: 12px; }
        .section-title::before, .section-title::after { content: ""; flex: 1; height: 1px; background: #ddd; }
        .info-box { background: #fdf2f2; border: 1px solid #f0d0d0; border-radius: 12px; padding: 16px 18px; margin-bottom: 18px; }
        .info-box h2 { font-size: 18px; color: #111; }
        .info-box p { font-size: 13px; color: #666; margin-top: 4px; }
        .stats { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 18px; }
        .stat { border-radius: 12px; padding: 18px; }
        .stat.red { background: #c0392b; color: #fff; }
        .stat.white { background: #f8f8f8; border: 1px solid #eee; }
        .stat small { font-size: 12px; opacity: 0.85; }
        .stat b { display: block; font-size: 26px; margin-top: 4px; }
        .stat.white b { color: #111; }
        .stat.white small { color: #888; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th { text-align: left; padding: 10px 8px; border-bottom: 2px solid #eee; color: #888; font-size: 12px; }
        td { padding: 12px 8px; border-bottom: 1px solid #f0f0f0; }
        .badge { background: #dcfce7; color: #166534; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; }
        .empty { text-align: center; color: #999; padding: 24px; font-size: 13px; }
        .modal-overlay { display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.6); z-index: 999; align-items: center; justify-content: center; padding: 20px; }
        .modal-overlay.show { display: flex; }
        .modal-box { background: #fff; width: 100%; max-width: 420px; border-radius: 16px; padding: 26px 26px 22px; box-shadow: 0 20px 50px rgba(0,0,0,0.4); }
        .modal-box h2 { font-size: 18px; font-weight: 800; color: #7a1f1f; margin-bottom: 16px; text-align: center; }
        .profile-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #eee; font-size: 13px; }
        .profile-row span:first-child { color: #888; }
        .profile-row span:last-child { font-weight: 700; color: #333; text-align: right; }
        .modal-close { width: 100%; padding: 11px; background: #B23A2A; color: #fff; border: none; border-radius: 10px; font-size: 14px; font-weight: 700; cursor: pointer; margin-top: 18px; }
        @media (max-width: 600px) { .stats { grid-template-columns: 1fr; } .header { flex-direction: column; text-align: center; } .header-left { text-align: center; } .profile-name b { max-width: 100px; } }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="header">
            <div class="header-title-wrap">
                <img src="{{ asset('sites-logo.jpg') }}" alt="SiTES Logo" class="logo-img">
                <div class="header-left">
                    <h1 class="sites-title"><span class="t-blue">SiT</span><span class="t-yellow">E</span><span class="t-blue">S Fund System</span></h1>
                    <p>Eastern Visayas State University - Tanauan Campus</p>
                    <span>Fund Collection & Expense Management</span>
                </div>
            </div>
            <div class="header-actions">
                {{-- PROFILE BUTTON WITH NAME --}}
                <div class="profile-wrap">
                    <button type="button" class="profile-btn" onclick="toggleProfileMenu(event)">
                        <span class="profile-avatar">{{ strtoupper(substr($student->first_name ?? 'A', 0, 1) . substr($student->last_name ?? 'O', 0, 1)) }}</span>
                        <span class="profile-name">
                            <b>{{ $student->full_name }}</b>
                            <small>{{ $student->school_id }}</small>
                        </span>
                        <span style="font-size: 10px;">▼</span>
                    </button>
                    <div id="profileMenu" class="profile-menu">
                        <div class="profile-menu-head">
                            <b>{{ $student->full_name }}</b>
                            <small>{{ $student->email }}</small>
                            <small>{{ $student->course_year_section }} | {{ $student->school_id }}</small>
                        </div>
                        <a href="#" onclick="openProfileModal(event)">👤 View My Profile</a>
                        <a href="/student-forgot-password">🔑 Change Password</a>
                    </div>
                </div>
                <form method="POST" action="{{ route('student-logout') }}">
                    @csrf
                    <button class="logout-btn" type="submit">Logout</button>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="section-title">STUDENT DASHBOARD</div>
            <div class="info-box">
                <h2>Welcome, {{ $student->full_name }}</h2>
                <p>School ID: {{ $student->school_id }} &nbsp;|&nbsp; {{ $student->course_year_section }} &nbsp;|&nbsp; {{ $student->email }} &nbsp;|&nbsp; Status: {{ ucfirst($student->status) }}</p>
            </div>
            <div class="stats">
                <div class="stat red"><small>Total Paid</small><b>₱{{ number_format($totalPaid, 2) }}</b></div>
                <div class="stat white"><small>Total Payments</small><b>{{ $student->payments->count() }} Records</b></div>
            </div>
            <div class="section-title">PAYMENT HISTORY</div>
            @if($student->payments->isEmpty())
                <p class="empty">No payments found yet.</p>
            @else
                <div style="overflow-x:auto;">
                    <table>
                        <thead><tr><th>Date</th><th>Fee / Description</th><th>Amount</th><th>Status</th></tr></thead>
                        <tbody>
                            @foreach($student->payments as $payment)
                            <tr>
                                <td>{{ $payment->created_at->format('M d, Y') }}</td>
                                <td>{{ $payment->fee->name ?? $payment->description ?? 'Payment' }}</td>
                                <td><b>₱{{ number_format($payment->amount, 2) }}</b></td>
                                <td><span class="badge">{{ ucfirst($payment->status ?? 'Paid') }}</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- MY PROFILE MODAL --}}
    <div id="profileModal" class="modal-overlay" onclick="if(event.target===this) closeProfileModal()">
        <div class="modal-box">
            <h2>My Profile</h2>
            <div class="profile-row"><span>Full Name</span><span>{{ $student->full_name }}</span></div>
            <div class="profile-row"><span>School ID</span><span>{{ $student->school_id }}</span></div>
            <div class="profile-row"><span>Email</span><span>{{ $student->email }}</span></div>
            <div class="profile-row"><span>Course / Year / Section</span><span>{{ $student->course_year_section }}</span></div>
            <div class="profile-row"><span>Status</span><span>{{ ucfirst($student->status) }}</span></div>
            <button type="button" class="modal-close" onclick="closeProfileModal()">Close</button>
        </div>
    </div>

    <script>
    function toggleProfileMenu(e) {
        e.stopPropagation();
        document.getElementById('profileMenu').classList.toggle('show');
    }
    function openProfileModal(e) {
        e.preventDefault();
        document.getElementById('profileMenu').classList.remove('show');
        document.getElementById('profileModal').classList.add('show');
    }
    function closeProfileModal() {
        document.getElementById('profileModal').classList.remove('show');
    }
    document.addEventListener('click', function(e) {
        var menu = document.getElementById('profileMenu');
        if (menu && !e.target.closest('.profile-wrap')) {
            menu.classList.remove('show');
        }
    });
    </script>
</body>
</html>