@extends('layouts.app')
@section('title', 'Pinjam Buku')
@section('topbar-title', 'Form Peminjaman Buku')
@section('sidebar-menu')
    <span class="menu-label">Menu Utama</span>
    <a href="{{ route('siswa.katalog') }}" class="menu-item active"><i class="fas fa-book"></i> Katalog Buku</a>
    <span class="menu-label">Lainnya</span>
    <a href="{{ route('siswa.dashboard') }}" class="menu-item"><i class="fas fa-home"></i> Dashboard</a>
    <a href="{{ route('siswa.peminjaman.riwayat') }}" class="menu-item"><i class="fas fa-history"></i> Riwayat Pinjam</a>
@endsection
@section('content')
<div style="max-width:600px;">
<div class="card" style="margin-bottom:18px;">
    <div class="card-header">
        <h3><i class="fas fa-book" style="color:#818cf8;margin-right:8px;"></i>Informasi Buku</h3>
    </div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
            <div>
                <div style="font-size:11px;color:#475569;text-transform:uppercase;margin-bottom:3px;">Judul</div>
                <div style="font-weight:700;color:#e2e8f0;">{{ $buku->judul }}</div>
            </div>
            <div>
                <div style="font-size:11px;color:#475569;text-transform:uppercase;margin-bottom:3px;">Pengarang</div>
                <div style="color:#e2e8f0;">{{ $buku->pengarang }}</div>
            </div>
            <div>
                <div style="font-size:11px;color:#475569;text-transform:uppercase;margin-bottom:3px;">Penerbit</div>
                <div style="color:#e2e8f0;">{{ $buku->penerbit }}</div>
            </div>
            <div>
                <div style="font-size:11px;color:#475569;text-transform:uppercase;margin-bottom:3px;">Stok Tersedia</div>
                <div style="color:#10b981;font-weight:700;">{{ $buku->stok_tersedia }}</div>
            </div>
            <div>
                <div style="font-size:11px;color:#475569;text-transform:uppercase;margin-bottom:3px;">Tanggal Pinjam</div>
                <div style="color:#818cf8;font-weight:600;">{{ \Carbon\Carbon::today()->isoFormat('D MMMM YYYY') }}</div>
            </div>
        </div>
        @if($buku->deskripsi)
        <div style="margin-top:12px;padding-top:12px;border-top:1px solid #2d3748;font-size:13px;color:#64748b;">{{ $buku->deskripsi }}</div>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-hand-pointer" style="color:#818cf8;margin-right:8px;"></i>Form Peminjaman</h3>
        <a href="{{ route('siswa.katalog') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('siswa.peminjaman.store') }}">
            @csrf
            <input type="hidden" name="buku_id" value="{{ $buku->id }}">
            <div class="form-group">
                <label class="form-label">Durasi Peminjaman (hari)</label>
                <input type="range" name="durasi_hari" id="durasi" min="1" max="14" value="7"
                    style="width:100%;accent-color:#6366f1;cursor:pointer;"
                    oninput="document.getElementById('durasi-val').textContent = this.value + ' hari'; updateReturn(this.value);">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-top:10px;">
                    <span style="font-size:13px;color:#64748b;">Durasi yang dipilih:</span>
                    <span id="durasi-val" style="font-size:18px;font-weight:700;color:#818cf8;">7 hari</span>
                </div>
                <div style="font-size:12px;color:#64748b;margin-top:6px;">
                    Estimasi tanggal kembali: <span id="tgl-kembali" style="color:#10b981;font-weight:600;"></span>
                </div>
                <small style="color:#f59e0b;font-size:11px;margin-top:4px;display:block;">⚠ Denda keterlambatan: Rp 1.000/hari</small>
            </div>
            <div style="padding:14px;background:#161b27;border:1px solid #2d3748;border-radius:8px;margin-bottom:18px;">
                <div style="font-size:12px;color:#64748b;margin-bottom:6px;">Aturan Peminjaman:</div>
                <ul style="font-size:12px;color:#94a3b8;margin:0;padding-left:18px;line-height:1.8;">
                    <li>Maksimal peminjaman 14 hari</li>
                    <li>Buku harus dikembalikan dalam kondisi baik</li>
                    <li>Keterlambatan dikenakan denda Rp 1.000/hari</li>
                </ul>
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;">
                <a href="{{ route('siswa.katalog') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-check-circle"></i> Konfirmasi Peminjaman</button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection
@push('scripts')
<script>
function updateReturn(days) {
    const d = new Date();
    d.setDate(d.getDate() + parseInt(days));
    const options = { day: 'numeric', month: 'long', year: 'numeric' };
    document.getElementById('tgl-kembali').textContent = d.toLocaleDateString('id-ID', options);
}
updateReturn(7);
</script>
@endpush
