@extends('layouts.app')
@section('title', 'Transaksi Peminjaman')
@section('topbar-title', 'Transaksi Peminjaman')
@section('sidebar-menu')
    <span class="menu-label">Menu Utama</span>
    <a href="{{ route('admin.dashboard') }}" class="menu-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <span class="menu-label">Manajemen</span>
    <a href="{{ route('admin.buku.index') }}" class="menu-item"><i class="fas fa-book"></i> Kelola Data Buku</a>
    <a href="{{ route('admin.anggota.index') }}" class="menu-item"><i class="fas fa-users"></i> Kelola Anggota</a>
    <a href="{{ route('admin.transaksi.index') }}" class="menu-item active"><i class="fas fa-exchange-alt"></i> Transaksi</a>
@endsection
@section('content')
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-exchange-alt" style="color:#818cf8;margin-right:8px;"></i>Daftar Transaksi</h3>
        <a href="{{ route('admin.transaksi.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Buat Transaksi</a>
    </div>
    <div class="card-body">
        <form method="GET" style="display:flex;gap:10px;margin-bottom:8px;flex-wrap:wrap;">
            <input type="text" name="search" class="form-control" placeholder="Kode, nama, judul buku..." value="{{ request('search') }}" style="max-width:280px;">
            <select name="status" class="form-control" style="width:160px;">
                <option value="">Semua Status</option>
                <option value="menunggu" {{ request('status')=='menunggu'?'selected':'' }}>Menunggu</option>
                <option value="dipinjam" {{ request('status')=='dipinjam'?'selected':'' }}>Dipinjam</option>
                <option value="terlambat" {{ request('status')=='terlambat'?'selected':'' }}>Terlambat</option>
                <option value="dikembalikan" {{ request('status')=='dikembalikan'?'selected':'' }}>Dikembalikan</option>
                <option value="ditolak" {{ request('status')=='ditolak'?'selected':'' }}>Ditolak</option>
            </select>
            <button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-filter"></i> Filter</button>
            @if(request()->hasAny(['search','status']))
                <a href="{{ route('admin.transaksi.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-times"></i></a>
            @endif
        </form>
    </div>
    <table>
        <thead>
            <tr><th>Kode</th><th>Anggota</th><th>Buku</th><th>Tgl Pinjam</th><th>Batas Kembali</th><th>Status</th><th>Denda</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse($transaksi as $t)
            <tr>
                <td><span style="font-family:monospace;font-size:11px;color:#818cf8;">{{ $t->kode_pinjam }}</span></td>
                <td>
                    <div style="font-weight:600;color:#e2e8f0;">{{ $t->user->name }}</div>
                    <div style="font-size:11px;color:#475569;">{{ $t->user->no_anggota }}</div>
                </td>
                <td style="max-width:200px;">{{ Str::limit($t->buku->judul, 30) }}</td>
                <td style="font-size:12px;">{{ $t->tanggal_pinjam->format('d/m/Y') }}</td>
                <td style="font-size:12px;">{{ $t->tanggal_kembali_rencana->format('d/m/Y') }}</td>
                <td>
                    @php $s = $t->status; @endphp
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
                        <span class="badge badge-danger" style="background:#7f1d1d;">Ditolak</span>
                    @endif
                </td>
                @php
                    $dendaDisplay = $t->denda;
                    if ($t->status === 'terlambat' && !$t->tanggal_kembali_aktual) {
                        $hariLambat = (int) \Carbon\Carbon::parse($t->tanggal_kembali_rencana)->diffInDays(now(), false);
                        $dendaDisplay = $hariLambat > 0 ? $hariLambat * 1000 : $t->denda;
                    }
                @endphp
                <td style="color:{{ $dendaDisplay > 0 ? '#ef4444' : '#475569' }};">
                    @if($dendaDisplay > 0)
                        Rp {{ number_format($dendaDisplay,0,',','.') }}
                        @if($t->status === 'terlambat' && !$t->tanggal_kembali_aktual)
                            <div style="font-size:10px;color:#f59e0b;">(estimasi)</div>
                        @endif
                    @else
                        -
                    @endif
                </td>
                <td>
                    <div style="display:flex;gap:5px;flex-wrap:wrap;">
                        <a href="{{ route('admin.transaksi.show', $t) }}" class="btn btn-secondary btn-sm"><i class="fas fa-eye"></i></a>
                        @if($t->status === 'menunggu')
                            {{-- Setujui --}}
                            <form method="POST" action="{{ route('admin.transaksi.approve', $t) }}" onsubmit="return confirm('Setujui permintaan peminjaman ini?')">
                                @csrf
                                <button type="submit" class="btn btn-sm" style="background:#10b981;color:#fff;" title="Setujui">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                            {{-- Tolak --}}
                            <form method="POST" action="{{ route('admin.transaksi.reject', $t) }}" onsubmit="return confirm('Tolak permintaan peminjaman ini?')">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm" title="Tolak">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                        @elseif(in_array($t->status, ['dipinjam', 'terlambat']) && !$t->tanggal_kembali_aktual)
                            <form method="POST" action="{{ route('admin.transaksi.kembalikan', $t) }}" onsubmit="return confirm('Kembalikan buku ini?')">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm" title="Proses Pengembalian"><i class="fas fa-undo"></i></button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('admin.transaksi.destroy', $t) }}" onsubmit="return confirm('Hapus transaksi ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" style="text-align:center;color:#475569;padding:30px;">Tidak ada data transaksi</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="card-body">{{ $transaksi->withQueryString()->links() }}</div>
</div>
@endsection
