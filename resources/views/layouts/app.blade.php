<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SiPerpus') - Perpustakaan Digital</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Inter',sans-serif;background:#080c14;color:#e2e8f0;min-height:100vh;}

        /* ───────────── Sidebar ───────────── */
        .sidebar{
            position:fixed;left:0;top:0;width:260px;height:100vh;
            background:linear-gradient(180deg,#0d1220 0%,#060a12 100%);
            border-right:1px solid rgba(99,102,241,.12);
            overflow-y:auto;z-index:100;
        }
        .sidebar::-webkit-scrollbar{width:3px;}
        .sidebar::-webkit-scrollbar-thumb{background:rgba(99,102,241,.2);border-radius:3px;}

        .sidebar-logo{padding:28px 22px 22px;border-bottom:1px solid rgba(99,102,241,.1);}
        .sidebar-logo .logo-icon{
            width:46px;height:46px;
            background:linear-gradient(135deg,#6366f1,#8b5cf6);
            border-radius:14px;display:flex;align-items:center;justify-content:center;
            font-size:20px;margin-bottom:12px;
            box-shadow:0 0 24px rgba(99,102,241,.45);
        }
        .sidebar-logo h1{font-size:21px;font-weight:800;color:#fff;letter-spacing:-0.5px;}
        .sidebar-logo p{font-size:11px;color:#374151;margin-top:3px;font-weight:500;}

        .sidebar-menu{padding:20px 12px;}
        .menu-label{
            font-size:10px;text-transform:uppercase;color:#374151;
            letter-spacing:1.8px;padding:14px 8px 6px;font-weight:700;
        }
        .menu-item{
            display:flex;align-items:center;gap:11px;
            padding:11px 14px;border-radius:10px;
            color:#6b7280;text-decoration:none;
            margin-bottom:3px;transition:all .2s;
            font-size:13.5px;font-weight:500;position:relative;
        }
        .menu-item i{width:18px;text-align:center;font-size:14px;}
        .menu-item:hover{background:rgba(99,102,241,.07);color:#a78bfa;}
        .menu-item.active{
            background:linear-gradient(135deg,rgba(99,102,241,.18),rgba(139,92,246,.1));
            color:#a78bfa;font-weight:600;
        }
        .menu-item.active::before{
            content:'';position:absolute;left:0;top:50%;transform:translateY(-50%);
            width:3px;height:55%;
            background:linear-gradient(180deg,#6366f1,#8b5cf6);
            border-radius:0 3px 3px 0;
        }

        /* ───────────── Main Content ───────────── */
        .main-content{margin-left:260px;min-height:100vh;background:#080c14;}
        .topbar{
            background:rgba(8,12,20,.75);
            backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);
            border-bottom:1px solid rgba(99,102,241,.1);
            padding:14px 28px;
            display:flex;justify-content:space-between;align-items:center;
            position:sticky;top:0;z-index:50;
        }
        .topbar-title{font-size:17px;font-weight:700;color:#fff;letter-spacing:-0.3px;}
        .topbar-right{display:flex;align-items:center;gap:16px;}
        .user-info{display:flex;align-items:center;gap:10px;}
        .user-avatar{
            width:38px;height:38px;
            background:linear-gradient(135deg,#6366f1,#8b5cf6);
            border-radius:50%;display:flex;align-items:center;justify-content:center;
            font-size:14px;font-weight:700;color:#fff;
            box-shadow:0 0 14px rgba(99,102,241,.4);
        }
        .user-name{font-size:13px;font-weight:600;color:#e2e8f0;}
        .user-role{font-size:11px;color:#4b5563;}
        .content-area{padding:28px;}

        /* ───────────── Buttons ───────────── */
        .btn{
            display:inline-flex;align-items:center;gap:8px;
            padding:9px 18px;border-radius:9px;
            font-size:13px;font-weight:600;cursor:pointer;
            border:none;text-decoration:none;transition:all .22s;
        }
        .btn-primary{
            background:linear-gradient(135deg,#6366f1,#8b5cf6);color:#fff;
            box-shadow:0 4px 16px rgba(99,102,241,.3);
        }
        .btn-primary:hover{opacity:.9;transform:translateY(-1px);box-shadow:0 6px 22px rgba(99,102,241,.5);}
        .btn-danger{
            background:linear-gradient(135deg,#ef4444,#dc2626);color:#fff;
            box-shadow:0 4px 14px rgba(239,68,68,.25);
        }
        .btn-danger:hover{opacity:.9;transform:translateY(-1px);}
        .btn-success{
            background:linear-gradient(135deg,#10b981,#059669);color:#fff;
            box-shadow:0 4px 14px rgba(16,185,129,.25);
        }
        .btn-success:hover{opacity:.9;transform:translateY(-1px);}
        .btn-secondary{
            background:rgba(17,24,39,.9);color:#94a3b8;
            border:1px solid rgba(99,102,241,.15);
        }
        .btn-secondary:hover{background:rgba(30,41,59,.9);color:#e2e8f0;border-color:rgba(99,102,241,.35);}
        .btn-sm{padding:6px 13px;font-size:12px;}

        /* ───────────── Cards ───────────── */
        .card{
            background:rgba(13,18,32,.95);
            border:1px solid rgba(99,102,241,.12);
            border-radius:14px;overflow:hidden;
            box-shadow:0 4px 30px rgba(0,0,0,.35);
        }
        .card-header{
            padding:18px 22px;
            border-bottom:1px solid rgba(99,102,241,.08);
            display:flex;justify-content:space-between;align-items:center;
            background:rgba(99,102,241,.025);
        }
        .card-header h3{font-size:15px;font-weight:700;color:#fff;}
        .card-body{padding:20px;}

        /* ───────────── Tables ───────────── */
        table{width:100%;border-collapse:collapse;}
        th{
            padding:12px 16px;text-align:left;
            font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;
            color:#4b5563;background:rgba(99,102,241,.04);
            border-bottom:1px solid rgba(99,102,241,.1);
        }
        td{
            padding:14px 16px;font-size:13px;color:#cbd5e1;
            border-bottom:1px solid rgba(99,102,241,.06);
        }
        tr:last-child td{border-bottom:none;}
        tr:hover td{background:rgba(99,102,241,.04);}

        /* ───────────── Badges ───────────── */
        .badge{padding:4px 10px;border-radius:20px;font-size:11px;font-weight:600;letter-spacing:.3px;}
        .badge-success{background:rgba(16,185,129,.1);color:#10b981;border:1px solid rgba(16,185,129,.2);}
        .badge-warning{background:rgba(245,158,11,.1);color:#f59e0b;border:1px solid rgba(245,158,11,.2);}
        .badge-danger{background:rgba(239,68,68,.1);color:#ef4444;border:1px solid rgba(239,68,68,.2);}
        .badge-info{background:rgba(99,102,241,.1);color:#818cf8;border:1px solid rgba(99,102,241,.2);}

        /* ───────────── Alerts ───────────── */
        .alert{
            padding:13px 18px;border-radius:10px;margin-bottom:16px;
            font-size:13px;display:flex;align-items:center;gap:10px;
        }
        .alert-success{background:rgba(16,185,129,.07);border:1px solid rgba(16,185,129,.22);color:#10b981;}
        .alert-error{background:rgba(239,68,68,.07);border:1px solid rgba(239,68,68,.22);color:#ef4444;}

        /* ───────────── Forms ───────────── */
        .form-group{margin-bottom:20px;}
        .form-label{
            display:block;font-size:12.5px;font-weight:600;
            color:#9ca3af;margin-bottom:7px;letter-spacing:.3px;
        }
        .form-control{
            width:100%;padding:11px 15px;
            background:rgba(6,10,18,.9);border:1px solid rgba(99,102,241,.14);
            border-radius:9px;color:#e2e8f0;font-size:13px;
            transition:all .2s;font-family:'Inter',sans-serif;
        }
        .form-control:focus{
            outline:none;border-color:#6366f1;
            box-shadow:0 0 0 3px rgba(99,102,241,.11);
            background:rgba(6,10,18,1);
        }
        .form-control::placeholder{color:#374151;}
        select.form-control option{background:#0d1220;}

        /* ───────────── Stat Cards ───────────── */
        .stat-card{
            background:linear-gradient(135deg,var(--start),var(--end));
            border-radius:14px;padding:24px;overflow:hidden;position:relative;
            box-shadow:0 8px 32px rgba(0,0,0,.25);
        }
        .stat-card::before{
            content:'';position:absolute;right:-30px;top:-30px;
            width:100px;height:100px;border-radius:50%;background:rgba(255,255,255,.08);
        }
        .stat-card::after{
            content:'';position:absolute;right:20px;bottom:-20px;
            width:70px;height:70px;border-radius:50%;background:rgba(255,255,255,.05);
        }
        .stat-value{font-size:36px;font-weight:800;color:#fff;line-height:1;letter-spacing:-1px;}
        .stat-label{font-size:12px;color:rgba(255,255,255,.65);margin-top:8px;font-weight:500;}
        .stat-icon{font-size:22px;color:rgba(255,255,255,.45);margin-bottom:12px;}

        /* ───────────── Pagination ───────────── */
        .pagination{display:flex;gap:4px;justify-content:center;margin-top:20px;}
        .pagination a,.pagination span{
            padding:7px 13px;border-radius:7px;font-size:12px;font-weight:600;
            text-decoration:none;background:rgba(13,18,32,.95);
            color:#6b7280;border:1px solid rgba(99,102,241,.12);
        }
        .pagination a:hover{background:rgba(99,102,241,.1);color:#a78bfa;border-color:rgba(99,102,241,.3);}
        .pagination .active span{
            background:linear-gradient(135deg,#6366f1,#8b5cf6);
            color:#fff;border-color:transparent;
            box-shadow:0 4px 14px rgba(99,102,241,.35);
        }

        /* ───────────── Logout ───────────── */
        .logout-btn{
            background:none;border:none;cursor:pointer;color:#4b5563;
            font-size:13px;display:flex;align-items:center;gap:8px;
            padding:10px 14px;border-radius:9px;transition:all .2s;
            width:100%;font-family:'Inter',sans-serif;font-weight:500;
        }
        .logout-btn:hover{background:rgba(239,68,68,.09);color:#ef4444;}

        @media(max-width:768px){.sidebar{transform:translateX(-100%)}.main-content{margin-left:0}}
    </style>
    @stack('styles')
</head>
<body>
<div class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon"><i class="fas fa-book-open"></i></div>
        <h1>SiPerpus</h1>
        <p>Sistem Perpustakaan Digital</p>
    </div>
    <nav class="sidebar-menu">
        @yield('sidebar-menu')
    </nav>
    <div style="padding:16px 12px;border-top:1px solid rgba(99,102,241,.1);margin-top:auto;">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn" style="width:100%">
                <i class="fas fa-sign-out-alt"></i> Keluar
            </button>
        </form>
    </div>
</div>
<div class="main-content">
    <div class="topbar">
        <div class="topbar-title">@yield('topbar-title', 'Dashboard')</div>
        <div class="topbar-right">
            <div class="user-info">
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div>
                    <div class="user-name">{{ auth()->user()->name }}</div>
                    <div class="user-role">{{ ucfirst(auth()->user()->role) }} · {{ auth()->user()->no_anggota }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="content-area">
        @if(session('success'))
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-times-circle"></i>
                <ul style="list-style:none;margin:0;padding:0;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </div>
</div>

@if(auth()->check() && auth()->user()->role === 'siswa')
{{-- Chatbot Pustakawan Virtual UI --}}
<div id="chatbot-container" style="position:fixed;bottom:24px;right:24px;z-index:9999;font-family:'Inter',sans-serif;">
    <!-- Tombol Buka Tutup Chat -->
    <button id="chatbot-toggle" style="width:60px;height:60px;border-radius:50%;background:linear-gradient(135deg,#6366f1,#8b5cf6);border:none;color:#fff;font-size:24px;cursor:pointer;box-shadow:0 8px 24px rgba(99,102,241,0.4);display:flex;align-items:center;justify-content:center;transition:transform 0.2s;">
        <i class="fas fa-robot"></i>
    </button>

    <!-- Window Chat -->
    <div id="chatbot-window" style="display:none;position:absolute;bottom:80px;right:0;width:340px;height:450px;background:#1a1f2e;border:1px solid #2d3748;border-radius:16px;box-shadow:0 12px 32px rgba(0,0,0,0.5);overflow:hidden;flex-direction:column;">
        
        <!-- Header -->
        <div style="background:linear-gradient(135deg,#1e293b,#0f172a);padding:16px;border-bottom:1px solid #334155;display:flex;align-items:center;gap:12px;">
            <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;color:#fff;font-size:16px;">
                <i class="fas fa-robot"></i>
            </div>
            <div style="flex:1;">
                <div style="font-weight:700;font-size:14px;color:#fff;">Pustakawan Virtual</div>
                <div style="font-size:11px;color:#10b981;display:flex;align-items:center;gap:4px;">
                    <div style="width:6px;height:6px;background:#10b981;border-radius:50%;"></div> Online
                </div>
            </div>
            <button id="chatbot-close" style="background:none;border:none;color:#94a3b8;cursor:pointer;font-size:16px;padding:4px;"><i class="fas fa-times"></i></button>
        </div>

        <!-- Body / Messages -->
        <div id="chatbot-messages" style="flex:1;padding:16px;overflow-y:auto;display:flex;flex-direction:column;gap:12px;background:#161b27;">
            <!-- Pesan Bot Pertama -->
            <div style="display:flex;gap:8px;max-width:85%;">
                <div style="width:28px;height:28px;border-radius:50%;background:#334155;display:flex;align-items:center;justify-content:center;color:#fff;font-size:12px;flex-shrink:0;">
                    <i class="fas fa-robot"></i>
                </div>
                <div style="background:#1e293b;padding:10px 14px;border-radius:14px;border-top-left-radius:4px;font-size:13px;color:#e2e8f0;line-height:1.4;">
                    Halo {{ auth()->user()->name }}! Ada buku yang ingin dicari? Coba ketik seperti: <br><i>"Cari buku tentang pemrograman web tahun 2024"</i>
                </div>
            </div>
        </div>

        <!-- Foot / Input -->
        <div style="padding:12px;background:#1a1f2e;border-top:1px solid #334155;">
            <form id="chatbot-form" style="display:flex;gap:8px;position:relative;">
                <input type="text" id="chatbot-input" placeholder="Tanya Pustakawan..." required autocomplete="off"
                    style="flex:1;background:#0f1117;border:1px solid #334155;color:#e2e8f0;padding:10px 14px;border-radius:20px;font-size:13px;outline:none;transition:border-color 0.2s;">
                <button type="submit" style="width:40px;height:40px;border-radius:50%;background:#6366f1;border:none;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:background 0.2s;">
                    <i class="fas fa-paper-plane" style="margin-left:-2px;"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('chatbot-toggle');
    const closeBtn  = document.getElementById('chatbot-close');
    const windowEl  = document.getElementById('chatbot-window');
    const messagesEl= document.getElementById('chatbot-messages');
    const formEl    = document.getElementById('chatbot-form');
    const inputEl   = document.getElementById('chatbot-input');

    // Toggle logic
    let isOpen = false;
    function toggleChat() {
        isOpen = !isOpen;
        windowEl.style.display = isOpen ? 'flex' : 'none';
        if(isOpen) {
            toggleBtn.style.transform = 'scale(0.8)';
            setTimeout(() => inputEl.focus(), 100);
        } else {
            toggleBtn.style.transform = 'scale(1)';
        }
    }

    toggleBtn.addEventListener('click', toggleChat);
    closeBtn.addEventListener('click', toggleChat);

    function appendMessage(sender, text, isHtml = false) {
        const div = document.createElement('div');
        div.style.display = 'flex';
        div.style.gap = '8px';
        div.style.maxWidth = '85%';
        div.style.marginBottom = '2px';
        
        if (sender === 'user') {
            div.style.alignSelf = 'flex-end';
            div.style.flexDirection = 'row-reverse';
            div.innerHTML = `
                <div style="background:#6366f1;padding:10px 14px;border-radius:14px;border-top-right-radius:4px;font-size:13px;color:#fff;line-height:1.4;">
                    ${text.replace(/</g, "&lt;").replace(/>/g, "&gt;")}
                </div>
            `;
        } else {
            div.style.alignSelf = 'flex-start';
            const content = isHtml ? text : text.replace(/</g, "&lt;").replace(/>/g, "&gt;");
            div.innerHTML = `
                <div style="width:28px;height:28px;border-radius:50%;background:#334155;display:flex;align-items:center;justify-content:center;color:#fff;font-size:12px;flex-shrink:0;">
                    <i class="fas fa-robot"></i>
                </div>
                <div style="background:#1e293b;padding:10px 14px;border-radius:14px;border-top-left-radius:4px;font-size:13px;color:#e2e8f0;line-height:1.4;">
                    ${content}
                </div>
            `;
        }
        
        messagesEl.appendChild(div);
        messagesEl.scrollTop = messagesEl.scrollHeight;
    }

    formEl.addEventListener('submit', function(e) {
        e.preventDefault();
        const msg = inputEl.value.trim();
        if(!msg) return;

        // Tampilkan pesan user
        appendMessage('user', msg);
        inputEl.value = '';

        // Tampilkan typing indicator
        const typingId = 'typing-' + Date.now();
        const typingDiv = document.createElement('div');
        typingDiv.id = typingId;
        typingDiv.style.display = 'flex';
        typingDiv.style.gap = '8px';
        typingDiv.style.alignSelf = 'flex-start';
        typingDiv.innerHTML = `
            <div style="width:28px;height:28px;border-radius:50%;background:#334155;display:flex;align-items:center;justify-content:center;color:#fff;font-size:12px;flex-shrink:0;">
                <i class="fas fa-robot"></i>
            </div>
            <div style="background:#1e293b;padding:10px 14px;border-radius:14px;border-top-left-radius:4px;font-size:13px;color:#e2e8f0;display:flex;gap:4px;align-items:center;">
                <div style="width:6px;height:6px;background:#64748b;border-radius:50%;animation:pulse 1s infinite;"></div>
                <div style="width:6px;height:6px;background:#64748b;border-radius:50%;animation:pulse 1s infinite .2s;"></div>
                <div style="width:6px;height:6px;background:#64748b;border-radius:50%;animation:pulse 1s infinite .4s;"></div>
            </div>
        `;
        messagesEl.appendChild(typingDiv);
        messagesEl.scrollTop = messagesEl.scrollHeight;

        // Kirim via fetch
        fetch('{{ route("siswa.chatbot.message") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ message: msg })
        })
        .then(res => res.json())
        .then(data => {
            document.getElementById(typingId).remove();
            if (data.type === 'html') {
                appendMessage('bot', data.html, true);
            } else {
                appendMessage('bot', data.text, true); // text support html bold inside
            }
        })
        .catch(err => {
            document.getElementById(typingId).remove();
            appendMessage('bot', 'Maaf, terjadi kesalahan saat menyambung ke server.');
            console.error(err);
        });
    });
});
</script>
<style>
@keyframes pulse { 0%,100%{opacity:.4;} 50%{opacity:1;} }
#chatbot-input:focus { border-color:#6366f1 !important; box-shadow:0 0 0 2px rgba(99,102,241,0.2) !important; }
</style>
@endif

@stack('scripts')
</body>
</html>
