<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration - SiTES Fund System</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Segoe UI', Arial, sans-serif; background: #07122E; min-height: 100vh; display: flex; align-items: flex-start; justify-content: center; padding: 28px 16px 32px; }
        .card { background: #FFFFFF; width: 100%; max-width: 560px; border-radius: 18px; border: 2px solid #FFFFFF; box-shadow: 0 25px 60px rgba(0,0,0,0.55), 0 0 0 1px rgba(255,255,255,0.25); overflow: hidden; }
        /* ===== TOP HEADER - RED ===== */
        .card-header { background: linear-gradient(180deg, #b91c1c 0%, #991B1B 55%, #7F1D1D 100%); padding: 28px 42px 22px; display: flex; flex-direction: column; align-items: center; text-align: center; border-bottom: 4px solid #FACC15; }
        .logo-circle { width: 84px; height: 84px; border-radius: 50%; overflow: hidden; border: 3px solid #FACC15; background: #fff; box-shadow: 0 0 0 3px #fff, 0 8px 20px rgba(0,0,0,0.35); margin-bottom: 12px; }
        .logo-circle img { width: 100%; height: 100%; object-fit: cover; transform: scale(1.35); display: block; }
        .brand { font-size: 32px; font-weight: 900; letter-spacing: -0.5px; line-height: 1; color: #38bdf8; text-shadow: 0 2px 8px rgba(0,0,0,0.3); }
        .brand .gold { color: #FACC15; }
        .brand .light { color: #7dd3fc; }
        .school { color: #FFFFFF; font-size: 14px; font-weight: 700; margin-top: 8px; line-height: 1.4; }
        .school span { display: block; }
        .subtitle { color: #FECACA; font-size: 13.5px; margin: 8px 0 0; }
        /* ===== BOTTOM - WHITE FORM ===== */
        .card-body { padding: 6px 42px 24px; }
        .badge { margin: 18px 0 6px; color: #111827; font-size: 14px; font-weight: 900; letter-spacing: 2px; text-transform: uppercase; display: flex; align-items: center; gap: 12px; justify-content: center; }
        .badge::before, .badge::after { content: ""; height: 1px; width: 55px; background: #D1D5DB; display: inline-block; }
        label { display: block; font-size: 13.5px; font-weight: 600; color: #374151; margin: 14px 0 6px; }
        input, select { width: 100%; padding: 11px 14px; border: 1px solid #D1D5DB; border-radius: 10px; font-size: 14px; outline: none; background: #fff; color: #111827; min-width: 0; }
        input:focus, select:focus { border-color: #991B1B; box-shadow: 0 0 0 3px #FEE2E2; }
        input::placeholder { color: #9CA3AF; }
        .row { display: flex; gap: 12px; }
        .row > div { flex: 1; min-width: 0; }
        .error { color: #DC2626; font-size: 12px; margin-top: 4px; }
        .section-label { font-size: 11px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; color: #991B1B; margin: 20px 0 0; padding-bottom: 6px; border-bottom: 1px solid #F3F4F6; }
        .password-wrap { position: relative; width: 100%; }
        .password-wrap input { padding-right: 42px; width: 100%; }
        .eye-btn { position: absolute; right: 8px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; color: #9CA3AF; padding: 0; }
        .eye-btn:hover { color: #991B1B; }
        .eye-btn svg { width: 20px; height: 20px; }
        .eye-btn .eye-off { display: none; }
        .eye-btn.show .eye-on { display: none; }
        .eye-btn.show .eye-off { display: block; }
        .check { display: flex; align-items: flex-start; gap: 10px; margin-top: 14px; font-size: 13px; color: #6B7280; line-height: 1.4; cursor: pointer; }
        .check input[type="checkbox"] { appearance: auto !important; -webkit-appearance: checkbox !important; width: 18px !important; height: 18px !important; min-width: 18px !important; min-height: 18px !important; margin: 1px 0 0 0 !important; padding: 0 !important; accent-color: #991B1B; cursor: pointer; flex-shrink: 0; display: block !important; opacity: 1 !important; }
        .check a { color: #991B1B; font-weight: 700; text-decoration: underline; cursor: pointer; }
        .terms-modal { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.6); z-index: 999; align-items: center; justify-content: center; padding: 16px; }
        .terms-modal.open { display: flex; }
        .terms-box { background: #fff; width: 100%; max-width: 480px; max-height: 80vh; overflow-y: auto; border-radius: 16px; padding: 24px; }
        .terms-box h3 { margin: 0 0 12px; color: #991B1B; }
        .terms-box p, .terms-box li { font-size: 13px; color: #374151; line-height: 1.6; }
        .terms-close { width: 100%; margin-top: 16px; padding: 11px; background: #991B1B; color: #fff; border: none; border-radius: 10px; font-weight: 700; cursor: pointer; }
        .btn { width: 100%; margin-top: 18px; padding: 13px; background: #991B1B; color: #fff; border: none; border-radius: 10px; font-weight: 700; font-size: 15px; cursor: pointer; }
        .btn:hover { background: #7F1D1D; }
        .footer-bottom { text-align: center; margin-top: 18px; font-size: 11.5px; color: #9CA3AF; line-height: 1.6; }
        @media (max-width: 600px) { .card-header { padding: 24px 20px 20px; } .card-body { padding: 6px 20px 20px; } .row { flex-direction: column; } }
    </style>
</head>
<body>
<div class="card">
    <div class="card-header">
        <div class="logo-circle">
            <img src="{{ asset('SITES-LOGO.jpg') }}" alt="SiTES Logo">
        </div>
        <div class="brand">SiT<span class="gold">E</span>S <span class="light">Fund System</span></div>
        <div class="school">
            <span>Eastern Visayas State University</span>
            <span>Tanauan Campus</span>
        </div>
        <p class="subtitle">Fund Collection & Expense Management</p>
    </div>

    <div class="card-body">
        <div class="badge">Student Registration</div>

        <form method="POST" action="{{ route('student.register.store') }}">
            @csrf

            <!-- FIX FOR ERROR 1364: academic_year_id was missing -->
            <input type="hidden" name="academic_year_id" value="1">

            <div class="section-label">Student Information</div>

            <label>School ID *</label>
            <input name="school_id" value="{{ old('school_id') }}" placeholder="Enter your school ID" required>
            @error('school_id') <div class="error">{{ $message }}</div> @enderror

            <div class="row">
                <div>
                    <label>Last Name *</label>
                    <input name="last_name" value="{{ old('last_name') }}" placeholder="Enter last name" required>
                </div>
                <div>
                    <label>First Name *</label>
                    <input name="first_name" value="{{ old('first_name') }}" placeholder="Enter first name" required>
                </div>
            </div>

            <div class="row">
                <div>
                    <label>Middle Name</label>
                    <input name="middle_name" value="{{ old('middle_name') }}" placeholder="Enter middle name">
                </div>
                <div>
                    <label>Extension</label>
                    <input name="extension" value="{{ old('extension') }}" placeholder="Enter extension">
                </div>
            </div>

            <div class="row">
                <div>
                    <label>Course *</label>
                    <select name="course" required>
                        <option value="">-- Select --</option>
                        <option value="BSIT" {{ old('course') == 'BSIT' ? 'selected' : '' }}>BSIT</option>
                    </select>
                </div>
               
                <div>
                    <label>Year Level *</label>
                    <select name="year_level" required>
                        <option value="">-- Select --</option>
                        <option value="1st Year" {{ old('year_level') == '1st Year' ? 'selected' : '' }}>1st Year</option>
                        <option value="2nd Year" {{ old('year_level') == '2nd Year' ? 'selected' : '' }}>2nd Year</option>
                        <option value="3rd Year" {{ old('year_level') == '3rd Year' ? 'selected' : '' }}>3rd Year</option>
                        <option value="4th Year" {{ old('year_level') == '4th Year' ? 'selected' : '' }}>4th Year</option>
                    </select>
                </div>
                <div>
                    <label>Section</label>
                    <input name="section" value="{{ old('section') }}" placeholder="Enter section">
                </div>
            </div>

            <div class="section-label">Account Information</div>

            <label>Email Address *</label>
            <input name="email" type="email" value="{{ old('email') }}" placeholder="Enter your email address" required>
            @error('email') <div class="error">{{ $message }}</div> @enderror

            <div class="row">
                <div>
                    <label>Password *</label>
                    <div class="password-wrap">
                        <input id="password" name="password" type="password" placeholder="Enter password" required>
                        <button type="button" class="eye-btn" onclick="togglePassword('password', this)">
                            <svg class="eye-on" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg class="eye-off" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m3.53 3.53l.557.557M14.12 14.12l.557.557M3 3l18 18"/></svg>
                        </button>
                    </div>
                </div>
                <div>
                    <label>Confirm Password *</label>
                    <div class="password-wrap">
                        <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Confirm password" required>
                        <button type="button" class="eye-btn" onclick="togglePassword('password_confirmation', this)">
                            <svg class="eye-on" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg class="eye-off" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m3.53 3.53l.557.557M14.12 14.12l.557.557M3 3l18 18"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            <label class="check">
                <input type="checkbox" name="terms" id="termsCheckbox" required>
                <span>I have read and agree to the <a href="#" onclick="openTerms(event)">Terms and Conditions</a></span>
            </label>

            <button class="btn" type="submit">Register</button>
            <p style="text-align: center; margin-top: 16px; font-size: 13px; color: #666;">
    Already have an account? <a href="{{ route('student-login') }}" style="color: #c0392b; font-weight: 700; text-decoration: none;">Login here</a>
</p>
        </form>

        <p class="footer-bottom">
            For account assistance, please contact the SiTES Treasurer.<br>
            © 2026 SiTES - EVSU Tanauan Campus. All rights reserved.
        </p>
    </div>
</div>

<!-- Terms Modal -->
<div class="terms-modal" id="termsModal" onclick="if(event.target===this) closeTerms()">
    <div class="terms-box">
        <h3>Terms and Conditions</h3>
        <p>By registering in the SiTES Fund System, you agree to:</p>
        <ul>
            <li>Provide accurate and complete information during registration.</li>
            <li>Keep your account credentials confidential and not share them with others.</li>
            <li>Use the system only for viewing your own payment records and e-receipts.</li>
            <li>Pay the required SiTES fees on or before the deadline set by the officers.</li>
            <li>Understand that all payment records are verified by the SiTES Treasurer.</li>
            <li>Contact the SiTES Treasurer for any concerns regarding your account or payments.</li>
        </ul>
        <p>© 2026 SiTES - EVSU Tanauan Campus. All rights reserved.</p>
        <button type="button" class="terms-close" onclick="closeTerms()">I Understand</button>
    </div>
</div>

<script>
function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);
    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    btn.classList.toggle('show', isHidden);
}
function openTerms(e) {
    if(e) e.preventDefault();
    document.getElementById('termsModal').classList.add('open');
}
function closeTerms() {
    document.getElementById('termsModal').classList.remove('open');
}
</script>
</body>
</html>