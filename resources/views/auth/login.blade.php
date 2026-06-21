{{-- resources/views/auth/login.blade.php --}}
{{-- 1. Tambahkan ini di paling atas file --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<style>
* { box-sizing: border-box; }
  body { margin: 0; padding: 0; }
  
  .login-wrap {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #f0f4f8;
    padding: 20px;
  }
  
  .login-card {
    display: grid;
    grid-template-columns: 400px 460px; /* Fixed width agar konsisten */
    width: 100%;
    max-width: 860px;
    height: 540px; /* Dibatasi agar tidak scroll */
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 32px rgba(0,0,0,0.10);
  }

  @media (max-width: 800px) {
    .login-card { grid-template-columns: 1fr; height: auto; }
    .login-left { display: none; }
  }

  /* ── Sisi kiri ── */
  .login-left {
    background: #1a3a5c;
    padding: 2.5rem;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
  }
  .login-left::before {
    content: '';
    position: absolute;
    width: 280px; height: 280px;
    border-radius: 50%;
    border: 55px solid rgba(255,255,255,0.05);
    top: -70px; right: -70px;
  }
  .login-left::after {
    content: '';
    position: absolute;
    width: 180px; height: 180px;
    border-radius: 50%;
    border: 35px solid rgba(255,255,255,0.05);
    bottom: -40px; left: -40px;
  }
  .brand-icon {
    width: 52px; height: 52px;
    background: #2e86de;
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 1.25rem;
    font-size: 24px; color: #fff;
  }
  .brand-title {
    font-size: 22px; font-weight: 600; color: #fff;
    line-height: 1.3; margin-bottom: 6px;
  }
  .brand-sub { font-size: 13px; color: rgba(255,255,255,0.5); line-height: 1.6; }
  .feature-item {
    display: flex; align-items: flex-start; gap: 12px;
    margin-bottom: 1.25rem;
  }
  .feature-icon {
    width: 36px; height: 36px; min-width: 36px;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.2);
    display: flex; align-items: center; justify-content: center;
    font-size: 16px; color: #5bb8ff;
  }
  .feature-text p  { font-size: 13px; font-weight: 600; color: rgba(255,255,255,0.9); margin-bottom: 2px; }
  .feature-text span { font-size: 12px; color: rgba(255,255,255,0.45); }
  .badge-row   { display: flex; gap: 8px; flex-wrap: wrap; }
  .badge-pill  {
    padding: 4px 10px; border-radius: 20px; font-size: 11px;
    border: 0.5px solid rgba(255,255,255,0.15);
    color: rgba(255,255,255,0.6);
  }
  .badge-pill.bpjs  { background: rgba(46,134,222,0.15); color: #5bb8ff; border-color: rgba(91,184,255,0.3); }
  .badge-pill.other { background: rgba(255,255,255,0.08); }

/* ── Sisi kanan ── */
  .login-right {
    background: #fff;
    padding: 2.5rem;
    display: flex;
    flex-direction: column;
    justify-content: center; /* Konten di tengah secara vertikal */
  }

  .login-right h2 { font-size: 20px; font-weight: 700; color: #1a202c; margin-bottom: 6px; }
  .login-right .subtitle { font-size: 13px; color: #718096; margin-bottom: 1.5rem; }

  /* Sesuaikan margin form agar lebih padat */
  .form-group { margin-bottom: 1rem; }
  .btn-login { margin-top: 0.5rem; }

  /* Role selector */
  .role-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-bottom: 1.5rem; }
  .role-opt  { display: none; }
  .role-lbl  {
    display: flex; flex-direction: column; align-items: center; gap: 4px;
    padding: 8px 6px; border-radius: 10px;
    border: 1px solid #e2e8f0;
    cursor: pointer; font-size: 11px; font-weight: 600;
    color: #718096; background: #f7fafc;
    transition: all .15s; text-align: center;
  }
  .role-lbl i { font-size: 18px; }
  .role-opt:checked + .role-lbl {
    border-color: #2e86de;
    background: #ebf4ff;
    color: #2e86de;
  }

  /* Form elements */
  .form-group  { margin-bottom: 1.125rem; }
  .form-label  { display: block; font-size: 12px; font-weight: 600; color: #4a5568; margin-bottom: 5px; }
  .input-wrap  { position: relative; }
  .input-icon  { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); font-size: 16px; color: #a0aec0; pointer-events: none; }
  .form-input  {
    width: 100%; padding: 10px 12px 10px 36px;
    font-size: 14px; border-radius: 10px;
    border: 1px solid #e2e8f0; background: #f7fafc;
    color: #1a202c; outline: none;
    transition: border-color .15s, background .15s;
  }
  .form-input:focus { border-color: #2e86de; background: #fff; box-shadow: 0 0 0 3px rgba(46,134,222,0.12); }
  .toggle-pw {
    position: absolute; right: 11px; top: 50%; transform: translateY(-50%);
    background: none; border: none; cursor: pointer;
    font-size: 16px; color: #a0aec0; padding: 0;
  }

  /* Extras row */
  .extras { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; }
  .remember { display: flex; align-items: center; gap: 6px; font-size: 12px; color: #718096; cursor: pointer; }
  .remember input { accent-color: #2e86de; width: 14px; height: 14px; }
  .forgot-link { font-size: 12px; color: #2e86de; text-decoration: none; font-weight: 600; }
  .forgot-link:hover { text-decoration: underline; }

  /* Submit button */
  .btn-login {
    width: 100%; padding: 11px;
    background: #1a3a5c; color: #fff;
    border: none; border-radius: 10px;
    font-size: 14px; font-weight: 700; cursor: pointer;
    display: flex; align-items: center; justify-content: center; gap: 8px;
    transition: background .15s;
  }
  .btn-login:hover { background: #2e86de; }

  /* Divider */
  .divider { display: flex; align-items: center; gap: 10px; margin: 1rem 0; }
  .divider hr { flex: 1; border: none; border-top: 1px solid #e2e8f0; }
  .divider span { font-size: 11px; color: #a0aec0; }

  /* Status pills */
  .status-row { display: flex; gap: 8px; }
  .status-pill {
    flex: 1; display: flex; align-items: center; justify-content: center; gap: 5px;
    padding: 7px; border-radius: 8px; font-size: 11px; font-weight: 600;
    border: 1px solid #e2e8f0; background: #f7fafc; color: #718096;
  }
  .status-dot { width: 6px; height: 6px; border-radius: 50%; }
  .dot-green { background: #38a169; }
  .dot-blue  { background: #2e86de; }

  .login-footer { margin-top: 1.5rem; font-size: 11px; color: #a0aec0; text-align: center; }
</style>

<div class="login-wrap">
  <div class="login-card">

    {{-- ══════════ SISI KIRI ══════════ --}}
    <div class="login-left">
      <div>
        <div class="brand-title">SIM-RJ<br>Rawat Jalan</div>
        <p class="brand-sub">Sistem Informasi Manajemen<br>Pendaftaran Rawat Jalan Terpadu</p>
      </div>

      <div>
        <div class="feature-item"><div class="feature-icon"><i class="fa-solid fa-id-card"></i></div><div class="feature-text"><p>Pendaftaran BPJS & Non-BPJS</p></div></div>
        <div class="feature-item"><div class="feature-icon"><i class="fa-solid fa-calendar-check"></i></div><div class="feature-text"><p>Antrian & Penjadwalan</p></div></div>
        <div class="feature-item"><div class="feature-icon"><i class="fa-solid fa-file-medical"></i></div><div class="feature-text"><p>Rekam Medis & Laporan</p></div></div>
      </div>

      <div class="badge-row">
        <span class="badge-pill bpjs">BPJS Kesehatan</span>
        <span class="badge-pill other">Non-BPJS</span>
      </div>
    </div>

    {{-- ══════════ SISI KANAN ══════════ --}}
    <div class="login-right">
      <h2>Masuk ke sistem</h2>
      <p class="subtitle">Akses panel administrasi pendaftaran.<br>Masukkan kredensial Anda.</p>

      <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="form-group">
          <label class="form-label">Email</label>
          <div class="input-wrap">
            <i class="fa-solid fa-envelope input-icon"></i>
            <input type="email" name="email" class="form-input" placeholder="nama@gmail.com" required>
          </div>
        </div>

        {{-- Password Section --}}
        <div class="form-group">
          <label class="form-label">Password</label>
          <div class="input-wrap">
            {{-- Icon Lock di kiri --}}
            <i class="fa-solid fa-lock input-icon"></i>
            
            <input type="password" name="password" id="password" class="form-input" placeholder="••••••••" required>
            
            {{-- Tombol Toggle Mata di kanan --}}
            <button type="button" class="toggle-pw" onclick="togglePw()" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); border: none; background: transparent; cursor: pointer; color: #a0aec0;">
              <i class="fa-regular fa-eye" id="eye-icon"></i>
            </button>
          </div>
        </div>

        <div class="extras">
          <label class="remember"><input type="checkbox" name="remember"> Ingat saya</label>
          @if (Route::has('password.request'))
            <a class="forgot-link" href="{{ route('password.request') }}">Lupa password?</a>
          @endif
        </div>

        <button type="submit" class="btn-login">Masuk ke Sistem</button>
      </form>

      <div class="divider"><hr><span>Status sistem</span><hr></div>
      <div class="status-row">
        <div class="status-pill"><span class="status-dot dot-green"></span> Aktif</div>
        <div class="status-pill"><i class="fa-regular fa-clock"></i> <span id="jam-now">--:--</span></div>
      </div>
    </div>

  </div>
</div>

<script>
  // Jam real-time
  (function tick() {
    const d = new Date();
    document.getElementById('jam-now').textContent =
      d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
    setTimeout(tick, 1000);
  })();

  // Toggle show/hide password
  function togglePw() {
    const inp  = document.getElementById('password');
    const icon = document.getElementById('eye-icon');
    if (inp.type === 'password') {
      inp.type = 'text';
      icon.className = 'fa-regular fa-eye-slash';
    } else {
      inp.type = 'password';
      icon.className = 'fa-regular fa-eye';
    }
  }
</script>