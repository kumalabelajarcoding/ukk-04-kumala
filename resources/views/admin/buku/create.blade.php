@extends('layouts.app')
@section('title', 'Tambah Buku')
@section('topbar-title', 'Tambah Buku Baru')
@section('sidebar-menu')
    <span class="menu-label">Menu Utama</span>
    <a href="{{ route('admin.dashboard') }}" class="menu-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <span class="menu-label">Manajemen</span>
    <a href="{{ route('admin.buku.index') }}" class="menu-item active"><i class="fas fa-book"></i> Kelola Data Buku</a>
    <a href="{{ route('admin.anggota.index') }}" class="menu-item"><i class="fas fa-users"></i> Kelola Anggota</a>
    <a href="{{ route('admin.transaksi.index') }}" class="menu-item"><i class="fas fa-exchange-alt"></i> Transaksi</a>
@endsection
@section('content')
<div style="max-width:700px;">
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-plus-circle" style="color:#818cf8;margin-right:8px;"></i>Tambah Buku Baru</h3>
        <a href="{{ route('admin.buku.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.buku.store') }}">
            @csrf
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label">Kode Buku</label>
                    <input type="text" name="kode_buku" class="form-control" placeholder="BK-009" value="{{ old('kode_buku') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="kategori" class="form-control" placeholder="Teknologi" value="{{ old('kategori') }}" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Judul Buku</label>
                <input type="text" name="judul" class="form-control" placeholder="Masukkan judul buku" value="{{ old('judul') }}" required>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label">Pengarang</label>
                    <input type="text" name="pengarang" class="form-control" placeholder="Nama pengarang" value="{{ old('pengarang') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Penerbit</label>
                    <input type="text" name="penerbit" class="form-control" placeholder="Nama penerbit" value="{{ old('penerbit') }}" required>
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" class="form-control" placeholder="2024" value="{{ old('tahun_terbit') }}" min="1900" max="{{ date('Y') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Jumlah Stok</label>
                    <input type="number" name="stok" class="form-control" placeholder="5" value="{{ old('stok', 1) }}" min="1" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi singkat buku...">{{ old('deskripsi') }}</textarea>
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;">
                <a href="{{ route('admin.buku.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Buku</button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection
