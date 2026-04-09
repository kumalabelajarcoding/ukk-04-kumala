<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SiPerpus</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Inter',sans-serif;background:#0f1117;min-height:100vh;display:flex;}
        .left-panel{flex:1;background:linear-gradient(135deg,#1a1f2e 0%,#0f1117 100%);position:relative;overflow:hidden;display:flex;flex-direction:column;justify-content:center;padding:60px;}
        .left-panel::before{content:'';position:absolute;top:-100px;right:-100px;width:400px;height:400px;border-radius:50%;background:radial-gradient(circle,rgba(99,102,241,.2),transparent 70%);pointer-events:none;}
        .left-panel::after{content:'';position:absolute;bottom:-100px;left:-100px;width:300px;height:300px;border-radius:50%;background:radial-gradient(circle,rgba(139,92,246,.15),transparent 70%);pointer-events:none;}
        .brand{display:flex;align-items:center;gap:14px;margin-bottom:60px;}
        .brand-icon{width:50px;height:50px;background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px;color:#fff;}
        .brand-text h1{font-size:24px;font-weight:800;color:#fff;}
        .brand-text p{font-size:12px;color:#64748b;margin-top:2px;}
        .hero-title{font-size:42px;font-weight:800;color:#fff;line-height:1.2;margin-bottom:16px;}
        .hero-title span{background:linear-gradient(135deg,#6366f1,#a78bfa);-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
        .hero-sub{font-size:16px;color:#64748b;line-height:1.7;}
        .features{margin-top:48px;display:flex;flex-direction:column;gap:16px;}
        .feature{display:flex;align-items:center;gap:14px;}
        .feature-icon{width:36px;height:36px;border-radius:8px;background:rgba(99,102,241,.15);display:flex;align-items:center;justify-content:center;color:#818cf8;font-size:14px;}
        .feature-text{font-size:14px;color:#94a3b8;font-weight:500;}
        .right-panel{width:480px;display:flex;align-items:center;justify-content:center;padding:40px;}
        .login-box{width:100%;max-width:420px;}
        .login-box h2{font-size:28px;font-weight:800;color:#fff;margin-bottom:6px;}
        .login-box p{font-size:14px;color:#64748b;margin-bottom:32px;}
        .form-group{margin-bottom:18px;}
        .form-label{display:block;font-size:13px;font-weight:600;color:#94a3b8;margin-bottom:7px;}
        .input-wrap{position:relative;}
        .input-icon{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:#475569;font-size:14px;}
        .form-control{width:100%;padding:11px 14px 11px 38px;background:#1a1f2e;border:1px solid #2d3748;border-radius:9px;color:#e2e8f0;font-size:14px;transition:all .2s;font-family:'Inter',sans-serif;}
        .form-control:focus{outline:none;border-color:#6366f1;box-shadow:0 0 0 3px rgba(99,102,241,.15);}
        .form-control::placeholder{color:#475569;}
        .btn-login{width:100%;padding:13px;background:linear-gradient(135deg,#6366f1,#8b5cf6);border:none;border-radius:9px;color:#fff;font-size:15px;font-weight:700;cursor:pointer;transition:all .3s;letter-spacing:.3px;}
        .btn-login:hover{transform:translateY(-2px);box-shadow:0 8px 25px rgba(99,102,241,.4);}
        .register-link{text-align:center;margin-top:20px;font-size:13px;color:#64748b;}
        .register-link a{color:#818cf8;text-decoration:none;font-weight:600;}
        .register-link a:hover{color:#a78bfa;}
        .alert{padding:11px 14px;border-radius:8px;margin-bottom:18px;font-size:13px;background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);color:#f87171;display:flex;align-items:center;gap:8px;}
        .divider{display:flex;align-items:center;gap:12px;margin:20px 0;color:#374151;font-size:12px;}
        .divider::before,.divider::after{content:'';flex:1;height:1px;background:#2d3748;}
        .role-tabs{display:flex;gap:8px;margin-bottom:24px;}
        .role-tab{flex:1;padding:10px;border-radius:8px;background:#1a1f2e;border:1.5px solid #2d3748;color:#64748b;font-size:13px;font-weight:600;cursor:pointer;text-align:center;transition:all .2s;}
        .role-tab.active{background:rgba(99,102,241,.15);border-color:#6366f1;color:#818cf8;}
        @media(max-width:900px){.left-panel{display:none;}.right-panel{width:100%;}}
    </style>
</head>
<body>
<div class="left-panel">
    <div class="brand">
        <div class="brand-icon"><i class="fas fa-book-open"></i></div>
        <div class="brand-text">
            <h1>SiPerpus</h1>
            <p>Sistem Informasi Perpustakaan</p>
        </div>
    </div>
    <h2 class="hero-title">Aplikasi <span>Peminjaman Buku</span> Digital</h2>
    <p class="hero-sub">Kelola perpustakaan sekolah dengan mudah. Peminjaman, pengembalian, dan manajemen buku dalam satu platform modern.</p>
    <div class="features">
        <div class="feature"><div class="feature-icon"><i class="fas fa-search"></i></div><div class="feature-text">Pencarian buku cepat dan akurat</div></div>
        <div class="feature"><div class="feature-icon"><i class="fas fa-exchange-alt"></i></div><div class="feature-text">Peminjaman & pengembalian mudah</div></div>
        <div class="feature"><div class="feature-icon"><i class="fas fa-chart-bar"></i></div><div class="feature-text">Laporan dan statistik real-time</div></div>
        <div class="feature"><div class="feature-icon"><i class="fas fa-users"></i></div><div class="feature-text">Manajemen anggota lengkap</div></div>
    </div>
</div>
<div class="right-panel">
    <div class="login-box">
        <h2>Selamat Datang</h2>
        <p>Masuk ke akun SiPerpus Anda</p>
        @if($errors->any())
            <div class="alert"><i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Email</label>
                <div class="input-wrap">
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" name="email" class="form-control" placeholder="contoh@email.com" value="{{ old('email') }}" required autofocus>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="input-wrap">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
            </div>
            <button type="submit" class="btn-login"><i class="fas fa-sign-in-alt"></i> &nbsp;Masuk</button>
        </form>
        <div class="divider">atau</div>
        <div class="register-link">Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai Siswa</a></div>
        <div style="margin-top:24px;padding:14px;background:#1a1f2e;border:1px solid #2d3748;border-radius:9px;">
            <div style="font-size:11px;color:#475569;margin-bottom:8px;font-weight:600;text-transform:uppercase;letter-spacing:.5px;">Akun Demo</div>
            <div style="font-size:12px;color:#64748b;line-height:1.8;">
                <div><span style="color:#818cf8;">Admin:</span> admin@perpus.com / admin123</div>
                <div><span style="color:#10b981;">Siswa:</span> budi@siswa.com / siswa123</div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
