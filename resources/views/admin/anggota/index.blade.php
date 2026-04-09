@extends('layouts.app')
@section('title', 'Kelola Anggota')
@section('topbar-title', 'Kelola Anggota')
@section('sidebar-menu')
    <span class="menu-label">Menu Utama</span>
    <a href="{{ route('admin.dashboard') }}" class="menu-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <span class="menu-label">Manajemen</span>
    <a href="{{ route('admin.buku.index') }}" class="menu-item"><i class="fas fa-book"></i> Kelola Data Buku</a>
    <a href="{{ route('admin.anggota.index') }}" class="menu-item active"><i class="fas fa-users"></i> Kelola Anggota</a>
    <a href="{{ route('admin.transaksi.index') }}" class="menu-item"><i class="fas fa-exchange-alt"></i> Transaksi</a>
@endsection
@section('content')
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-users" style="color:#818cf8;margin-right:8px;"></i>Daftar Anggota</h3>
        <a href="{{ route('admin.anggota.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Anggota</a>
    </div>
    <div class="card-body">
        <form method="GET" style="display:flex;gap:10px;margin-bottom:8px;">
            <input type="text" name="search" class="form-control" placeholder="Cari nama, no. anggota, kelas..." value="{{ request('search') }}" style="max-width:360px;">
            <button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-search"></i> Cari</button>
            @if(request('search'))
                <a href="{{ route('admin.anggota.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-times"></i></a>
            @endif
        </form>
    </div>
    <table>
        <thead><tr><th>#</th><th>No. Anggota</th><th>Nama</th><th>Kelas</th><th>Email</th><th>No. HP</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
            @forelse($anggota as $i => $a)
            <tr>
                <td style="color:#475569;">{{ $anggota->firstItem() + $i }}</td>
                <td><span style="font-family:monospace;color:#818cf8;">{{ $a->no_anggota }}</span></td>
                <td style="font-weight:600;color:#e2e8f0;">{{ $a->name }}</td>
                <td>{{ $a->kelas }}</td>
                <td style="color:#64748b;">{{ $a->email }}</td>
                <td>{{ $a->no_hp ?? '-' }}</td>
                <td><span class="badge {{ $a->status === 'aktif' ? 'badge-success' : 'badge-danger' }}">{{ ucfirst($a->status) }}</span></td>
                <td>
                    <div style="display:flex;gap:6px;">
                        <a href="{{ route('admin.anggota.edit', $a) }}" class="btn btn-secondary btn-sm"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="{{ route('admin.anggota.destroy', $a) }}" onsubmit="return confirm('Hapus anggota ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" style="text-align:center;color:#475569;padding:30px;">Belum ada anggota</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="card-body">{{ $anggota->withQueryString()->links() }}</div>
</div>
@endsection
