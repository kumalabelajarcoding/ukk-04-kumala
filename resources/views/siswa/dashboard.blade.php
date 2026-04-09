@extends('layouts.app')
@section('title', 'Dashboard Siswa')
@section('topbar-title', 'Dashboard Siswa')
@section('sidebar-menu')
    <span class="menu-label">Menu Utama</span>
    <a href="{{ route('siswa.katalog') }}" class="menu-item"><i class="fas fa-book"></i> Katalog Buku</a>
    <span class="menu-label">Lainnya</span>
    <a href="{{ route('siswa.dashboard') }}" class="menu-item active"><i class="fas fa-home"></i> Dashboard</a>
    <a href="{{ route('siswa.peminjaman.riwayat') }}" class="menu-item"><i class="fas fa-history"></i> Riwayat Pinjam</a>
@endsection
@push('styles')
<style>
.welcome-banner{
    background:linear-gradient(135deg,rgba(99,102,241,.18),rgba(139,92,246,.12));
    border:1px solid rgba(99,102,241,.2);
    border-radius:16px;padding:24px 28px;
    margin-bottom:28px;
    position:relative;overflow:hidden;
}
.welcome-banner::after{
    content:'\f518';font-family:'Font Awesome 6 Free';font-weight:900;
    position:absolute;right:24px;top:50%;transform:translateY(-50%);
    font-size:80px;color:rgba(99,102,241,.12);
}
.welcome-banner h2{font-size:22px;font-weight:800;color:#fff;letter-spacing:-0.5px;}
.welcome-banner p{color:#6b7280;font-size:13.5px;margin-top:5px;}
.welcome-banner span{color:#818cf8;font-weight:600;}

.stats-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-bottom:28px;}

.bottom-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px;}

.loan-item{
    padding:15px 22px;border-bottom:1px solid rgba(99,102,241,.06);
    transition:background .2s;
}
.loan-item:last-child{border-bottom:none;}
.loan-item:hover{background:rgba(99,102,241,.04);}
.loan-item-title{font-weight:600;color:#e2e8f0;font-size:13px;}
.loan-item-sub{font-size:11px;color:#4b5563;margin-top:4px;}

.popular-item{
    padding:13px 22px;border-bottom:1px solid rgba(99,102,241,.06);
    display:flex;align-items:center;gap:14px;transition:background .2s;
}
.popular-item:last-child{border-bottom:none;}
.popular-item:hover{background:rgba(99,102,241,.04);}
.popular-rank{
    width:30px;height:30px;border-radius:50%;
    background:linear-gradient(135deg,#6366f1,#8b5cf6);
    display:flex;align-items:center;justify-content:center;
    font-size:12px;font-weight:700;color:#fff;flex-shrink:0;
    box-shadow:0 4px 10px rgba(99,102,241,.3);
}
.popular-item-title{font-weight:600;color:#e2e8f0;font-size:13px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.popular-item-author{font-size:11px;color:#4b5563;}
</style>
@endpush
@section('content')

<div class="welcome-banner">
    <h2>Halo, {{ auth()->user()->name }}! 👋</h2>
    <p>No. Anggota: <span>{{ auth()->user()->no_anggota }}</span> &nbsp;·&nbsp; Kelas: {{ auth()->user()->kelas }}</p>
</div>

<div class="stats-grid">
    <div class="stat-card" style="--start:#6366f1;--end:#4f46e5;">
        <div class="stat-icon"><i class="fas fa-book-reader"></i></div>
        <div class="stat-value">{{ $totalPinjam }}</div>
        <div class="stat-label">Sedang Dipinjam</div>
    </div>
    <div class="stat-card" style="--start:#10b981;--end:#059669;">
        <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
        <div class="stat-value">{{ $totalSelesai }}</div>
        <div class="stat-label">Buku Dikembalikan</div>
    </div>
    <div class="stat-card" style="--start:#8b5cf6;--end:#7c3aed;">
        <div class="stat-icon"><i class="fas fa-layer-group"></i></div>
        <div class="stat-value">{{ $totalBuku }}</div>
        <div class="stat-label">Total Koleksi</div>
    </div>
</div>

<div class="bottom-grid">
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-clock" style="color:#f59e0b;margin-right:8px;"></i>Pinjaman Aktif</h3>
            <a href="{{ route('siswa.peminjaman.riwayat') }}" class="btn btn-secondary btn-sm">Lihat Semua</a>
        </div>
        <div>
            @forelse($recentPinjam as $p)
            <div class="loan-item">
                <div class="loan-item-title">{{ $p->buku->judul }}</div>
                <div class="loan-item-sub">
                    Kembali: {{ $p->tanggal_kembali_rencana->format('d M Y') }}
                    @php $diff = now()->diffInDays($p->tanggal_kembali_rencana, false); @endphp
                    @if($diff < 0)
                        <span style="color:#ef4444;"> · Terlambat {{ abs((int)$diff) }} hari</span>
                    @elseif($diff <= 2)
                        <span style="color:#f59e0b;"> · Segera dikembalikan</span>
                    @endif
                </div>
            </div>
            @empty
            <div style="padding:36px 20px;text-align:center;color:#374151;">
                <i class="fas fa-book-open" style="font-size:30px;margin-bottom:12px;opacity:.25;display:block;"></i>
                Tidak ada pinjaman aktif
            </div>
            @endforelse
        </div>
        <div style="padding:14px 22px;">
            <a href="{{ route('siswa.katalog') }}" class="btn btn-primary" style="width:100%;justify-content:center;"><i class="fas fa-search"></i> Cari Buku untuk Dipinjam</a>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-fire" style="color:#ef4444;margin-right:8px;"></i>Buku Populer</h3>
        </div>
        <div>
            @foreach($bukuPopuler as $i => $b)
            <div class="popular-item">
                <div class="popular-rank">{{ $i+1 }}</div>
                <div style="flex:1;min-width:0;">
                    <div class="popular-item-title">{{ $b->judul }}</div>
                    <div class="popular-item-author">{{ $b->pengarang }}</div>
                </div>
                @if($b->stok_tersedia > 0)
                    <a href="{{ route('siswa.peminjaman.create', $b) }}" class="btn btn-primary btn-sm">Pinjam</a>
                @else
                    <span class="badge badge-danger">Habis</span>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
