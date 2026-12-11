<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - SiTES Fund System</title>
    <link rel="icon" type="image/png" href="{{ asset('sites-logo.jpg') }}">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Arial, sans-serif; }
        html, body { min-height: 100%; }
        body { min-height: 100vh; display: flex; align-items: flex-start; justify-content: center; background: linear-gradient(180deg, #0f2a5a 0%, #1a3a7a 50%, #0f2a5a 100%); padding: 30px 20px; overflow-y: auto; }
        .card { background: #fff; width: 100%; max-width: 520px; border-radius: 16px; overflow: hidden; box-shadow: 0 20px 50px rgba(0,0,0,0.4); margin: auto 0; flex-shrink: 0; }
        .header { background: linear-gradient(180deg, #B23A2A 0%, #8A2418 55%, #6E1A10 100%); text-align: center; padding: 24px 14px 20px; border-bottom: 4px solid #d4a017; }
        .logo-img { width: 68px; height: 68px; object-fit: cover; border-radius: 50%; border: 2px solid #d4a017; background: #fff; display: block; margin: 0 auto 8px; }
        .header p { color: #fff; font-size: 15px; font-weight: 700; margin-top: 8px; line-height: 1.4; }
        .header span { color: #F5C6C0; font-size: 13px; }
        .body { padding: 24px 32px 18px; }
        .section-title { text-align: center; font-size: 14px; font-weight: 800; letter-spacing: 2px; color: #333; margin-bottom: 10px; display: flex; align-items: center; gap: 12px; }
        .section-title::before, .section-title::after { content: ""; flex: 1; height: 1px; background: #ddd; }
        .desc { text-align: center; font-size: 13px; color: #666; line-height: 1.5; margin-bottom: 20px; }
        .error { background: #fee2e2; color: #b91c1c; padding: 10px 12px; border-radius: 8px; font-size: 13px; margin-bottom: 14px; }
        .success { background: #dcfce7; color: #166534; padding: 10px 12px; border-radius: 8px; font-size: 13px; margin-bottom: 14px; }
        label { display: block; font-size: 13px; font-weight: 700; color: #333; margin-bottom: 6px; }
        input { width: 100%; padding: 12px 14px; border: 1.5px solid #ddd; border-radius: 10px; font-size: 14px; margin-bottom: 14px; outline: none; }
        input:focus { border-color: #c0392b; box-shadow: 0 0 0 3px rgba(192,57,43,0.12); }
        button { width: 100%; padding: 13px; background: #c0392b; color: #fff; border: none; border-radius: 10px; font-size: 15px; font-weight: 700; cursor: pointer; margin-top: 4px; }
        button:hover { background: #a93226; }
        .links { text-align: center; margin-top: 16px; font-size: 13px; color: #666; }
        .links a { color: #c0392b; font-weight: 700; text-decoration: none; }
        .footer { text-align: center; padding: 14px 20px 18px; font-size: 12px; color: #888; line-height: 1.6; }
        .footer a { color: #c0392b; font-weight: 700; text-decoration: underline; cursor: pointer; }
        .modal-overlay { display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.6); z-index: 999; align-items: center; justify-content: center; padding: 20px; }
        .modal-overlay.show { display: flex; }
        .modal-box { background: #fff; width: 100%; max-width: 620px; border-radius: 20px; padding: 32px 34px 28px; box-shadow: 0 20px 50px rgba(0,0,0,0.4); }
        .modal-box h2 { font-size: 24px; font-weight: 800; color: #7a1f1f; margin-bottom: 12px; }
        .modal-box .intro { font-size: 15px; color: #333; margin-bottom: 18px; line-height: 1.5; }
        .modal-box ul { list-style: disc; padding-left: 22px; font-size: 14.5px; color: #444; line-height: 1.6; }
        .modal-box ul li { margin-bottom: 10px; }
        .modal-box .copyright { font-size: 13px; color: #888; margin-top: 18px; }
        .modal-box .btn { display: block; width: 100%; padding: 13px; text-align: center; background: #B23A2A; color: #fff; border: none; border-radius: 10px; font-size: 15px; font-weight: 700; cursor: pointer; margin-top: 20px; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            <img src="{{ asset('sites-logo.jpg') }}" alt="SiTES Logo" class="logo-img">
            <h1 style="font-size: 46px !important; line-height: 1.1; margin: 0 0 10px 0; text-align: center; display: block; font-weight: 900;"><span style="color: #4DB8FF; font-size: 46px !important; font-weight: 900;">SiT</span><span style="color: #FFC107; font-size: 46px !important; font-weight: 900;">E</span><span style="color: #4DB8FF; font-size: 46px !important; font-weight: 900;">S Fund System</span></h1>
            <p>Eastern Visayas State University<br>Tanauan Campus</p>
            <span>Fund Collection & Expense Management</span>
        </div>
        <div class="body">
            <div class="section-title">FORGOT PASSWORD</div>
            <p class="desc">Enter your School ID and set your new password.</p>
            @if($errors->any())
                <div class="error">{{ $errors->first() }}</div>
            @endif
            @if(session('success'))
                <div class="success">{{ session('success') }}</div>
            @endif
            <form method="POST" action="/student-forgot-password">
                @csrf
                <label>School ID *</label>
                <input type="text" name="school_id" required placeholder="Enter your school ID" value="{{ old('school_id') }}">

                <label>New Password *</label>
                <div style="position: relative; margin-bottom: 14px;">
                    <input type="password" name="password" id="password" required placeholder="Enter new password" style="margin-bottom: 0; padding-right: 42px; width: 100%;">
                    <span onclick="togglePassword('password','eyeOpen1','eyeClosed1')" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; display: flex;">
                        <svg id="eyeOpen1" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#888" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        <svg id="eyeClosed1" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#888" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display: none;"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19M14.12 14.12a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                    </span>
                </div>

                <label>Confirm New Password *</label>
                <div style="position: relative; margin-bottom: 14px;">
                    <input type="password" name="password_confirmation" id="password_confirmation" required placeholder="Confirm new password" style="margin-bottom: 0; padding-right: 42px; width: 100%;">
                    <span onclick="togglePassword('password_confirmation','eyeOpen2','eyeClosed2')" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; display: flex;">
                        <svg id="eyeOpen2" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#888" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        <svg id="eyeClosed2" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#888" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display: none;"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19M14.12 14.12a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                    </span>
                </div>

                <button type="submit">Reset Password</button>
            </form>
            <p class="links">Remember your password? <a href="/student-login">Back to Login</a></p>
        </div>
        <div class="footer">
            By using this service, you understood and agree to the <a onclick="openTerms()">Terms and Conditions</a>.<br>
            © 2026 SiTES - EVSU Tanauan Campus. All rights reserved.
        </div>
    </div>

    <div id="termsModal" class="modal-overlay" onclick="if(event.target===this) closeTerms()">
        <div class="modal-box">
            <h2>Terms and Conditions</h2>
            <p class="intro">By registering in the SiTES Fund System, you agree to:</p>
            <ul>
                <li>Provide accurate and complete information during registration.</li>
                <li>Keep your account credentials confidential and not share them with others.</li>
                <li>Use the system only for viewing your own payment records and e-receipts.</li>
                <li>Pay the required SiTES fees on or before the deadline set by the officers.</li>
                <li>Understand that all payment records are verified by the SiTES Treasurer.</li>
                <li>Contact the SiTES Treasurer for any concerns regarding your account or payments.</li>
            </ul>
            <p class="copyright">© 2026 SiTES - EVSU Tanauan Campus. All rights reserved.</p>
            <button type="button" class="btn" onclick="closeTerms()">I Understand</button>
        </div>
    </div>

    <script>
    function togglePassword(inputId, openId, closedId) {
        var input = document.getElementById(inputId);
        var eyeOpen = document.getElementById(openId);
        var eyeClosed = document.getElementById(closedId);
        if (input.type === 'password') {
            input.type = 'text';
            eyeOpen.style.display = 'none';
            eyeClosed.style.display = 'block';
        } else {
            input.type = 'password';
            eyeOpen.style.display = 'block';
            eyeClosed.style.display = 'none';
        }
    }
    function openTerms() {
        document.getElementById('termsModal').classList.add('show');
    }
    function closeTerms() {
        document.getElementById('termsModal').classList.remove('show');
    }
    </script>
</body>
</html>