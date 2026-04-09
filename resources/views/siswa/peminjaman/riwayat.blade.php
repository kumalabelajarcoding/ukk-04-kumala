@extends('layouts.app')
@section('title', 'Riwayat Peminjaman')
@section('topbar-title', 'Riwayat Peminjaman Saya')
@section('sidebar-menu')
    <span class="menu-label">Menu Utama</span>
    <a href="{{ route('siswa.katalog') }}" class="menu-item"><i class="fas fa-book"></i> Katalog Buku</a>
    <span class="menu-label">Lainnya</span>
    <a href="{{ route('siswa.dashboard') }}" class="menu-item"><i class="fas fa-home"></i> Dashboard</a>
    <a href="{{ route('siswa.peminjaman.riwayat') }}" class="menu-item active"><i class="fas fa-history"></i> Riwayat Pinjam</a>
@endsection
@section('content')
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-history" style="color:#818cf8;margin-right:8px;"></i>Riwayat Peminjaman</h3>
        <a href="{{ route('siswa.katalog') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Pinjam Buku</a>
    </div>
    <div class="card-body">
        <form method="GET" style="display:flex;gap:10px;margin-bottom:8px;">
            <select name="status" class="form-control" style="width:180px;">
                <option value="">Semua Status</option>
                <option value="menunggu" {{ request('status')=='menunggu'?'selected':'' }}>Menunggu</option>
                <option value="dipinjam" {{ request('status')=='dipinjam'?'selected':'' }}>Dipinjam</option>
                <option value="terlambat" {{ request('status')=='terlambat'?'selected':'' }}>Terlambat</option>
                <option value="dikembalikan" {{ request('status')=='dikembalikan'?'selected':'' }}>Dikembalikan</option>
                <option value="ditolak" {{ request('status')=='ditolak'?'selected':'' }}>Ditolak</option>
            </select>
            <button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-filter"></i> Filter</button>
            @if(request('status'))
                <a href="{{ route('siswa.peminjaman.riwayat') }}" class="btn btn-secondary btn-sm"><i class="fas fa-times"></i></a>
            @endif
        </form>
    </div>
    <table>
        <thead>
            <tr><th>Kode</th><th>Buku</th><th>Tgl Pinjam</th><th>Batas Kembali</th><th>Tgl Kembali</th><th>Status</th><th>Denda</th></tr>
        </thead>
        <tbody>
            @forelse($peminjaman as $p)
            <tr>
                <td><span style="font-family:monospace;font-size:11px;color:#818cf8;">{{ $p->kode_pinjam }}</span></td>
                <td>
                    <div style="font-weight:600;color:#e2e8f0;font-size:13px;">{{ Str::limit($p->buku->judul, 35) }}</div>
                    <div style="font-size:11px;color:#64748b;">{{ $p->buku->pengarang }}</div>
                </td>
                <td style="font-size:12px;">{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                <td style="font-size:12px;">
                    @if(in_array($p->status, ['menunggu','dipinjam','terlambat']))
                        {{ $p->tanggal_kembali_rencana->format('d/m/Y') }}
                        @if(in_array($p->status, ['dipinjam','terlambat']))
                            @php $diff = now()->diffInDays($p->tanggal_kembali_rencana, false); @endphp
                            @if($diff < 0)
                                <div style="color:#ef4444;font-size:10px;">⚠ Lewat {{ abs((int)$diff) }} hari</div>
                            @elseif($diff <= 2)
                                <div style="color:#f59e0b;font-size:10px;">{{ (int)$diff }} hari lagi</div>
                            @endif
                        @endif
                    @else
                        -
                    @endif
                </td>
                <td style="font-size:12px;color:#10b981;">
                    {{ $p->tanggal_kembali_aktual ? $p->tanggal_kembali_aktual->format('d/m/Y') : '-' }}
                </td>
                <td>
                    @php $s = $p->status; @endphp
                    @if($s === 'menunggu')
                        <span class="badge" style="background:#f59e0b;color:#000;font-size:11px;padding:3px 10px;border-radius:12px;">
                            <i class="fas fa-clock" style="margin-right:3px;"></i>Menunggu
                        </span>
                    @elseif($s === 'dipinjam')
                        <span class="badge badge-warning">Dipinjam</span>
                    @elseif($s === 'terlambat')
                        <span class="badge badge-danger">Terlambat</span>
                    @elseif($s === 'dikembalikan')
                        <span class="badge badge-success">Dikembalikan</span>
                    @elseif($s === 'ditolak')
                        <span class="badge badge-danger" style="background:#7f1d1d;">
                            <i class="fas fa-times-circle" style="margin-right:3px;"></i>Ditolak
                        </span>
                    @endif
                </td>
                @php
                    $dendaDisplay = $p->denda;
                    if ($p->status === 'terlambat' && !$p->tanggal_kembali_aktual) {
                        $hariLambat = (int) \Carbon\Carbon::parse($p->tanggal_kembali_rencana)->diffInDays(now(), false);
                        $dendaDisplay = $hariLambat > 0 ? $hariLambat * 1000 : $p->denda;
                    }
                @endphp
                <td style="color:{{ $dendaDisplay > 0 ? '#ef4444' : '#475569' }};font-weight:{{ $dendaDisplay > 0 ? '700' : '400' }};">
                    @if($dendaDisplay > 0)
                        Rp {{ number_format($dendaDisplay,0,',','.') }}
                        @if($p->status === 'terlambat' && !$p->tanggal_kembali_aktual)
                            <div style="font-size:10px;color:#f59e0b;">(estimasi)</div>
                        @endif
                    @else
                        -
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;padding:40px;color:#475569;">
                    <i class="fas fa-book" style="font-size:28px;opacity:.3;display:block;margin-bottom:10px;"></i>
                    Belum ada riwayat peminjaman
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="card-body">{{ $peminjaman->withQueryString()->links() }}</div>
</div>
@endsection
