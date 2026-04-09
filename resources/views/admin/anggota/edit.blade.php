@extends('layouts.app')
@section('title', 'Edit Anggota')
@section('topbar-title', 'Edit Data Anggota')
@section('sidebar-menu')
    <span class="menu-label">Menu Utama</span>
    <a href="{{ route('admin.dashboard') }}" class="menu-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <span class="menu-label">Manajemen</span>
    <a href="{{ route('admin.buku.index') }}" class="menu-item"><i class="fas fa-book"></i> Kelola Data Buku</a>
    <a href="{{ route('admin.anggota.index') }}" class="menu-item active"><i class="fas fa-users"></i> Kelola Anggota</a>
    <a href="{{ route('admin.transaksi.index') }}" class="menu-item"><i class="fas fa-exchange-alt"></i> Transaksi</a>
@endsection
@section('content')
<div style="max-width:600px;">
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-user-edit" style="color:#818cf8;margin-right:8px;"></i>Edit: {{ $anggota->name }}</h3>
        <a href="{{ route('admin.anggota.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.anggota.update', $anggota) }}">
            @csrf @method('PUT')
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $anggota->name) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Kelas</label>
                    <input type="text" name="kelas" class="form-control" value="{{ old('kelas', $anggota->kelas) }}" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $anggota->email) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">No. Handphone</label>
                <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $anggota->no_hp) }}">
            </div>
            <div class="form-group">
                <label class="form-label">Password Baru <small style="color:#475569;">(kosongkan jika tidak diubah)</small></label>
                <input type="password" name="password" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="aktif" {{ $anggota->status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ $anggota->status === 'nonaktif' ? 'selected' : '' }}>Non-aktif</option>
                </select>
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:8px;">
                <a href="{{ route('admin.anggota.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection
