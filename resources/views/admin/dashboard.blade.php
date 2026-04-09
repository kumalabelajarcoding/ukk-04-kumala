@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('topbar-title', 'Dashboard Admin')

@section('sidebar-menu')
    <span class="menu-label">Menu Utama</span>
    <a href="{{ route('admin.dashboard') }}" class="menu-item active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <span class="menu-label">Manajemen</span>
    <a href="{{ route('admin.buku.index') }}" class="menu-item"><i class="fas fa-book"></i> Kelola Data Buku</a>
    <a href="{{ route('admin.anggota.index') }}" class="menu-item"><i class="fas fa-users"></i> Kelola Anggota</a>
    <a href="{{ route('admin.transaksi.index') }}" class="menu-item"><i class="fas fa-exchange-alt"></i> Transaksi</a>
@endsection

@section('content')
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin-bottom:28px;">
    <div class="stat-card" style="--start:#6366f1;--end:#4f46e5;">
        <div class="stat-icon"><i class="fas fa-book"></i></div>
        <div class="stat-value">{{ $totalBuku }}</div>
        <div class="stat-label">Total Koleksi Buku</div>
    </div>
    <div class="stat-card" style="--start:#10b981;--end:#059669;">
        <div class="stat-icon"><i class="fas fa-users"></i></div>
        <div class="stat-value">{{ $totalAnggota }}</div>
        <div class="stat-label">Total Anggota</div>
    </div>
    <div class="stat-card" style="--start:#f59e0b;--end:#d97706;">
        <div class="stat-icon"><i class="fas fa-book-reader"></i></div>
        <div class="stat-value">{{ $totalPinjam }}</div>
        <div class="stat-label">Sedang Dipinjam</div>
    </div>
    <div class="stat-card" style="--start:#ef4444;--end:#dc2626;">
        <div class="stat-icon"><i class="fas fa-exclamation-circle"></i></div>
        <div class="stat-value">{{ $totalTerlambat }}</div>
        <div class="stat-label">Terlambat Dikembalikan</div>
    </div>
</div>
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-history" style="color:#818cf8;margin-right:8px;"></i>Transaksi Terbaru</h3>
        <a href="{{ route('admin.transaksi.index') }}" class="btn btn-secondary btn-sm">Lihat Semua</a>
    </div>
    <div>
        <table>
            <thead>
                <tr>
                    <th>Kode</th><th>Anggota</th><th>Buku</th><th>Tgl Pinjam</th><th>Batas Kembali</th><th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentPeminjaman as $p)
                <tr>
                    <td><span style="font-family:monospace;color:#818cf8;">{{ $p->kode_pinjam }}</span></td>
                    <td>{{ $p->user->name }}</td>
                    <td>{{ Str::limit($p->buku->judul, 35) }}</td>
                    <td>{{ $p->tanggal_pinjam->format('d M Y') }}</td>
                    <td>{{ $p->tanggal_kembali_rencana->format('d M Y') }}</td>
                    <td>
                        @php $s = $p->status; @endphp
                        <span class="badge {{ $s==='dipinjam'?'badge-warning':($s==='dikembalikan'?'badge-success':'badge-danger') }}">
                            {{ ucfirst($s) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;color:#475569;padding:30px;">Belum ada transaksi</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
