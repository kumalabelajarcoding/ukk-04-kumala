@extends('layouts.app')
@section('title', 'Kelola Data Buku')
@section('topbar-title', 'Kelola Data Buku')
@section('sidebar-menu')
    <span class="menu-label">Menu Utama</span>
    <a href="{{ route('admin.dashboard') }}" class="menu-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <span class="menu-label">Manajemen</span>
    <a href="{{ route('admin.buku.index') }}" class="menu-item active"><i class="fas fa-book"></i> Kelola Data Buku</a>
    <a href="{{ route('admin.anggota.index') }}" class="menu-item"><i class="fas fa-users"></i> Kelola Anggota</a>
    <a href="{{ route('admin.transaksi.index') }}" class="menu-item"><i class="fas fa-exchange-alt"></i> Transaksi</a>
@endsection
@section('content')
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-book" style="color:#818cf8;margin-right:8px;"></i>Daftar Buku</h3>
        <a href="{{ route('admin.buku.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Buku</a>
    </div>
    <div class="card-body">
        <form method="GET" style="display:flex;gap:10px;margin-bottom:16px;">
            <input type="text" name="search" class="form-control" placeholder="Cari judul, pengarang, kode..." value="{{ request('search') }}" style="flex:1;max-width:320px;">
            <select name="kategori" class="form-control" style="width:180px;">
                <option value="">Semua Kategori</option>
                @foreach($kategoris as $kat)
                    <option value="{{ $kat }}" {{ request('kategori')==$kat?'selected':'' }}>{{ $kat }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-search"></i> Cari</button>
            @if(request('search') || request('kategori'))
                <a href="{{ route('admin.buku.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-times"></i></a>
            @endif
        </form>
    </div>
    <table>
        <thead><tr><th>#</th><th>Kode</th><th>Judul</th><th>Pengarang</th><th>Kategori</th><th>Stok</th><th>Tersedia</th><th>Aksi</th></tr></thead>
        <tbody>
            @forelse($buku as $i => $b)
            <tr>
                <td style="color:#475569;">{{ $buku->firstItem() + $i }}</td>
                <td><span style="font-family:monospace;color:#818cf8;">{{ $b->kode_buku }}</span></td>
                <td style="font-weight:600;color:#e2e8f0;">{{ $b->judul }}</td>
                <td>{{ $b->pengarang }}</td>
                <td><span class="badge badge-info">{{ $b->kategori }}</span></td>
                <td>{{ $b->stok }}</td>
                <td>
                    <span class="badge {{ $b->stok_tersedia > 0 ? 'badge-success' : 'badge-danger' }}">
                        {{ $b->stok_tersedia }}
                    </span>
                </td>
                <td>
                    <div style="display:flex;gap:6px;">
                        <a href="{{ route('admin.buku.edit', $b) }}" class="btn btn-secondary btn-sm"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="{{ route('admin.buku.destroy', $b) }}" onsubmit="return confirm('Hapus buku ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" style="text-align:center;color:#475569;padding:30px;">Tidak ada data buku</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="card-body">{{ $buku->withQueryString()->links() }}</div>
</div>
@endsection
