<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign In - SiTES Fund System</title>
<link rel="icon" type="image/png" href="{{ asset('sites-logo.jpg') }}">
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

*{box-sizing:border-box}
body{
  font-family:'Segoe UI',Arial,sans-serif;
  background:linear-gradient(135deg,var(--navy),#2A3A5E);
  display:flex;justify-content:center;align-items:center;
  min-height:100vh;margin:0;padding:14px 20px;
}
.login-card{
  background:#FFFFFF;
  padding:22px 32px 18px;
  border-radius:14px;
  border-top:6px solid var(--maroon);
  box-shadow:0 20px 40px rgba(27,42,74,.35);
  width:100%;max-width:540px;
}
.brand{text-align:center;margin-bottom:14px}
.brand-emblem{
  width:104px;height:104px;
  object-fit:contain;
  border-radius:50%;
  background:var(--navy);
  padding:4px;
  border:3px solid var(--gold);
  box-shadow:0 0 0 3px var(--navy), 0 8px 18px rgba(27,42,74,.22);
  display:block;
  margin:0 auto 10px;
}

.brand h2{margin:0 0 4px;color:var(--navy);font-size:22px}
.brand p{margin:0;color:var(--muted);font-size:12.5px;line-height:1.4}
.divider{
  text-align:center;font-size:11px;letter-spacing:1.2px;text-transform:uppercase;
  color:var(--muted);border-top:1px solid #E2E8F0;
  padding-top:12px;margin-bottom:14px;
}
.form-group{margin-bottom:12px}
label{display:block;font-size:13px;font-weight:600;margin-bottom:4px;color:var(--navy)}
input[type="email"],input[type="password"],input[type="text"]{
  width:100%;padding:9px 12px;padding-right:42px;
  border:1px solid var(--border);border-radius:8px;font-size:14px;outline:none;
}
input[type="email"]{padding-right:12px}
input:focus{border-color:var(--maroon);box-shadow:0 0 0 3px rgba(232,185,60,.25)}
.password-wrapper{position:relative}
.toggle-password{
  position:absolute;right:10px;top:50%;transform:translateY(-50%);
  background:none;border:none;cursor:pointer;color:#94A3B8;padding:4px;
  display:flex;align-items:center;width:auto;
}
.toggle-password:hover{color:var(--navy);background:none}
.toggle-password svg{width:20px;height:20px}
.form-row{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;font-size:12.5px}
.remember{display:flex;align-items:center;gap:6px;color:var(--muted)}
.remember input{width:auto;margin:0}
.terms-row{display:flex;align-items:flex-start;gap:6px;margin-bottom:14px;font-size:12.5px;color:var(--muted);line-height:1.4}
.terms-row input{width:auto;margin:2px 0 0 0;accent-color:var(--maroon)}
.terms-row a{color:var(--maroon);font-weight:700;text-decoration:none}
.terms-row a:hover{text-decoration:underline}
button[type="submit"]{
  width:100%;background:var(--maroon);color:#fff;border:none;
  padding:11px;border-radius:8px;font-weight:600;font-size:14px;cursor:pointer;
}
button[type="submit"]:hover{background:var(--navy)}
.err{background:#FEE2E2;color:#991B1B;padding:9px 12px;border-radius:8px;font-size:12.5px;margin-bottom:12px}
.login-footer{
  text-align:center;font-size:11.5px;color:var(--muted);
  margin-top:14px;line-height:1.45;
  border-top:1px solid #E2E8F0;padding-top:12px;
}
/* Terms Modal */
.terms-modal{display:none;position:fixed;inset:0;background:rgba(27,42,74,.7);z-index:999;justify-content:center;align-items:center;padding:20px}
.terms-box{background:#fff;max-width:600px;width:100%;max-height:85vh;overflow-y:auto;border-radius:12px;padding:28px;border-top:6px solid var(--gold)}
.terms-box h2{color:var(--navy);margin:0 0 4px}
.terms-box p.meta{font-size:12px;color:var(--muted);margin:0 0 16px}
.terms-content{font-size:13px;line-height:1.7;color:#334155}
.terms-content p{margin:0 0 12px}
.terms-actions{display:flex;gap:10px;margin-top:20px}
.btn-agree{flex:1;background:var(--maroon);color:#fff;border:none;padding:11px;border-radius:8px;font-weight:600;cursor:pointer}
.btn-close-terms{flex:1;background:#E2E8F0;color:var(--navy);border:none;padding:11px;border-radius:8px;font-weight:600;cursor:pointer}
@media(max-width:600px){
  .login-card{padding:20px 18px 16px;max-width:100%}
  .brand-emblem{width:84px;height:84px}
}
</style>
</head>
<body>
<div class="login-card">
  <div class="brand">
    <img src="{{ asset('SiTES-LOGO.jpg') }}" alt="SiTES Logo" style="width: 80px; height: 80px; object-fit: cover; border-radius: 50%; display: block; margin: 0 auto; border: 3px solid #FACC15; outline: 2px solid #2563EB; outline-offset: 3px; box-shadow: 0 4px 10px rgba(0,0,0,0.15);">
    
    <div style="text-align: center; margin-bottom: 8px;">
    <h1 style="margin: 10px 0 6px; font-size: 30px; font-weight: 800; line-height: 1;">
        <span style="background: linear-gradient(90deg, #38BDF8, #2563EB); -webkit-background-clip: text; background-clip: text; color: transparent;">SiT</span><span style="color: #FACC15;">E</span><span style="background: linear-gradient(90deg, #38BDF8, #2563EB); -webkit-background-clip: text; background-clip: text; color: transparent;">S</span>
        <span style="background: linear-gradient(90deg, #38BDF8, #2563EB); -webkit-background-clip: text; background-clip: text; color: transparent;">Fund System</span>
    </h1>

    <p style="margin: 0; color: #B91C1C; font-weight: 700; font-size: 14px; line-height: 1.4;">
        Eastern Visayas State University<br>
        Tanauan Campus
    </p>

    <p style="margin: 4px 0 0; color: #475569; font-size: 13px;">
        Fund Collection &amp; Expense Management
    </p>
</div>
  </div>

  <div class="divider">Authorized Personnel Only</div>

  @if($errors->any())
    <div class="err">{{ $errors->first() }}</div>
  @endif

  <form method="POST" action="{{ route('login.submit') }}">
    @csrf

    <div class="form-group">
      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Enter your institutional email" required autofocus>
    </div>

    <div class="form-group">
      <label for="password">Password</label>
      <div class="password-wrapper">
        <input type="password" id="password" name="password" placeholder="Enter your password" required>
        <button type="button" class="toggle-password" onclick="togglePassword()" aria-label="Show password">
          <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
          <svg id="eyeClosed" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" style="display:none;"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" /></svg>
        </button>
      </div>
    </div>

    <div class="form-row">
      <label class="remember"><input type="checkbox" name="remember"> Remember me</label>
      <span style="color:#94A3B8;">SiTES Organization</span>
    </div>

    <label class="terms-row">
      <input type="checkbox" name="terms" id="termsCheckbox" required>
      <span>I have read and agree to the <a href="#" onclick="openTerms(event)">Terms and Conditions</a></span>
    </label>

    <button type="submit">Sign In</button>
  </form>

  <div class="login-footer">
    For account assistance, please contact the SiTES Treasurer.<br>
    &copy; {{ date('Y') }} SiTES - EVSU Tanauan Campus. All rights reserved.
  </div>
</div>

<!-- TERMS AND CONDITIONS MODAL -->
<div id="termsModal" class="terms-modal">
  <div class="terms-box">
    <h2>Terms and Conditions</h2>
    <p class="meta">SiTES Fund System - EVSU Tanauan Campus | Last Updated: December 2026</p>
    <div class="terms-content">
      <p><strong>1. Purpose of the System</strong><br>This system is used exclusively for managing the collection of SiTES organization funds, recording full payments, tracking student balances, logging itemized expenses, and generating official receipts and liquidation reports.</p>
      <p><strong>2. Authorized Users</strong><br>Only authorized SiTES officers (President, Treasurer, Auditor) with an approved account may access this system. Accounts must not be shared with other persons.</p>
      <p><strong>3. Account Security</strong><br>Users are responsible for keeping their password confidential. Every transaction records the processing officer for accountability. Users must sign out after each session.</p>
      <p><strong>4. Accuracy &amp; Immutability of Records</strong><br>All student information, fee amounts, payments, and expenses must be entered accurately. Once a payment is recorded and a receipt is issued, it cannot be edited or deleted; erroneous entries must be voided with a valid reason.</p>
      <p><strong>5. Payment Policy</strong><br>Full payment is required per fee/event unless otherwise stated by organizational bylaws. Payments become official upon issuance of a receipt number.</p>
      <p><strong>6. Expense and Fund Transparency</strong><br>All expenses must be supported by a valid receipt, title, date, and particulars. Funds collected shall be used only for official SiTES activities and approved purposes.</p>
      <p><strong>7. Data Privacy</strong><br>Student names, school IDs, emails, and payment records are confidential and used solely for official organization purposes in accordance with the Data Privacy Act of 2012 (RA 10173).</p>
      <p><strong>8. Prohibited Actions</strong><br>Users must not falsify records, delete payment history to conceal transactions, access accounts without authorization, or use the system for unrelated purposes.</p>
      <p><strong>9. System Availability</strong><br>This system runs on a local server environment. Officers are responsible for regular database backups and proper shutdown procedures.</p>
      <p><strong>10. Acceptance</strong><br>By logging in and using this system, you agree to abide by these Terms and Conditions and the policies of SiTES and EVSU Tanauan Campus.</p>
    </div>
    <div class="terms-actions">
      <button type="button" class="btn-agree" onclick="acceptTerms()">I Agree</button>
      <button type="button" class="btn-close-terms" onclick="closeTerms()">Close</button>
    </div>
  </div>
</div>

<script>
function togglePassword(){
  const p = document.getElementById('password');
  const o = document.getElementById('eyeOpen');
  const c = document.getElementById('eyeClosed');
  if(p.type === 'password'){ p.type = 'text'; o.style.display = 'none'; c.style.display = 'block'; }
  else { p.type = 'password'; o.style.display = 'block'; c.style.display = 'none'; }
}
function openTerms(e){
  if(e) e.preventDefault();
  document.getElementById('termsModal').style.display = 'flex';
}
function closeTerms(){
  document.getElementById('termsModal').style.display = 'none';
}
function acceptTerms(){
  const box = document.getElementById('termsCheckbox');
  if(box) box.checked = true;
  closeTerms();
}
document.getElementById('termsModal').addEventListener('click', function(e){
  if(e.target === this) closeTerms();
});
</script>
</body>
</html>