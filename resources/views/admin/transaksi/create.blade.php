@extends('layouts.app')
@section('title', 'Buat Transaksi')
@section('topbar-title', 'Buat Transaksi Peminjaman')
@section('sidebar-menu')
    <span class="menu-label">Menu Utama</span>
    <a href="{{ route('admin.dashboard') }}" class="menu-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <span class="menu-label">Manajemen</span>
    <a href="{{ route('admin.buku.index') }}" class="menu-item"><i class="fas fa-book"></i> Kelola Data Buku</a>
    <a href="{{ route('admin.anggota.index') }}" class="menu-item"><i class="fas fa-users"></i> Kelola Anggota</a>
    <a href="{{ route('admin.transaksi.index') }}" class="menu-item active"><i class="fas fa-exchange-alt"></i> Transaksi</a>
@endsection
@section('content')
<div style="max-width:600px;">
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-plus-circle" style="color:#818cf8;margin-right:8px;"></i>Buat Transaksi Peminjaman</h3>
        <a href="{{ route('admin.transaksi.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.transaksi.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Pilih Anggota</label>
                <select name="user_id" class="form-control" required>
                    <option value="">-- Pilih Anggota --</option>
                    @foreach($anggota as $a)
                        <option value="{{ $a->id }}" {{ old('user_id') == $a->id ? 'selected' : '' }}>
                            {{ $a->no_anggota }} - {{ $a->name }} ({{ $a->kelas }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Pilih Buku</label>
                <select name="buku_id" class="form-control" required>
                    <option value="">-- Pilih Buku --</option>
                    @foreach($buku as $b)
                        <option value="{{ $b->id }}" {{ old('buku_id') == $b->id ? 'selected' : '' }}>
                            {{ $b->kode_buku }} - {{ $b->judul }} (Tersedia: {{ $b->stok_tersedia }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Durasi Peminjaman (hari)</label>
                <input type="number" name="durasi_hari" class="form-control" value="{{ old('durasi_hari', 7) }}" min="1" max="30" required>
                <small style="color:#475569;font-size:11px;margin-top:4px;display:block;">Maks. 30 hari. Denda keterlambatan Rp 1.000/hari.</small>
            </div>
            <div class="form-group">
                <label class="form-label">Keterangan <small style="color:#475569;">(opsional)</small></label>
                <textarea name="keterangan" class="form-control" rows="2" placeholder="Catatan tambahan...">{{ old('keterangan') }}</textarea>
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;">
                <a href="{{ route('admin.transaksi.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-check"></i> Buat Transaksi</button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection
