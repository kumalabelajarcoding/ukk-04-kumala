<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Anggota - SiPerpus</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Inter',sans-serif;background:#0f1117;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:30px;}
        .register-card{width:100%;max-width:500px;background:#1a1f2e;border:1px solid #2d3748;border-radius:16px;padding:40px;position:relative;overflow:hidden;}
        .register-card::before{content:'';position:absolute;top:-80px;right:-80px;width:200px;height:200px;border-radius:50%;background:radial-gradient(circle,rgba(99,102,241,.15),transparent 70%);}
        .logo{display:flex;align-items:center;gap:12px;margin-bottom:28px;}
        .logo-icon{width:44px;height:44px;background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;color:#fff;}
        .logo h1{font-size:22px;font-weight:800;color:#fff;}
        h2{font-size:22px;font-weight:700;color:#fff;margin-bottom:6px;}
        .subtitle{font-size:13px;color:#64748b;margin-bottom:28px;}
        .form-row{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
        .form-group{margin-bottom:16px;}
        .form-label{display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;text-transform:uppercase;letter-spacing:.4px;}
        .input-wrap{position:relative;}
        .input-icon{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#475569;font-size:13px;}
        .form-control{width:100%;padding:10px 12px 10px 36px;background:#0f1117;border:1px solid #2d3748;border-radius:8px;color:#e2e8f0;font-size:13px;font-family:'Inter',sans-serif;transition:all .2s;}
        .form-control:focus{outline:none;border-color:#6366f1;box-shadow:0 0 0 3px rgba(99,102,241,.15);}
        .form-control::placeholder{color:#475569;}
        .btn-register{width:100%;padding:12px;background:linear-gradient(135deg,#6366f1,#8b5cf6);border:none;border-radius:8px;color:#fff;font-size:14px;font-weight:700;cursor:pointer;transition:all .3s;margin-top:8px;}
        .btn-register:hover{transform:translateY(-2px);box-shadow:0 8px 25px rgba(99,102,241,.4);}
        .login-link{text-align:center;margin-top:16px;font-size:13px;color:#64748b;}
        .login-link a{color:#818cf8;text-decoration:none;font-weight:600;}
        .alert{padding:10px 14px;border-radius:8px;margin-bottom:16px;font-size:13px;background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);color:#f87171;}
    </style>
</head>
<body>
<div class="register-card">
    <div class="logo">
        <div class="logo-icon"><i class="fas fa-book-open"></i></div>
        <h1>SiPerpus</h1>
    </div>
    <h2>Daftar Anggota</h2>
    <p class="subtitle">Buat akun baru untuk mengakses perpustakaan digital</p>
    @if($errors->any())
        <div class="alert"><i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}</div>
    @endif
    <form method="POST" action="{{ route('register.post') }}">
        @csrf
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <div class="input-wrap">
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" name="name" class="form-control" placeholder="Nama Anda" value="{{ old('name') }}" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Kelas</label>
                <div class="input-wrap">
                    <i class="fas fa-school input-icon"></i>
                    <input type="text" name="kelas" class="form-control" placeholder="XII RPL 1" value="{{ old('kelas') }}" required>
                </div>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Email</label>
            <div class="input-wrap">
                <i class="fas fa-envelope input-icon"></i>
                <input type="email" name="email" class="form-control" placeholder="email@contoh.com" value="{{ old('email') }}" required>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">No. Handphone</label>
            <div class="input-wrap">
                <i class="fas fa-phone input-icon"></i>
                <input type="text" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx" value="{{ old('no_hp') }}">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="input-wrap">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Konfirmasi</label>
                <div class="input-wrap">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                </div>
            </div>
        </div>
        <button type="submit" class="btn-register"><i class="fas fa-user-plus"></i>&nbsp; Daftar Sekarang</button>
    </form>
    <div class="login-link">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></div>
</div>
</body>
</html>
