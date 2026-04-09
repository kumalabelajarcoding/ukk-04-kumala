@extends('layouts.app')
@section('title', 'Detail Transaksi')
@section('topbar-title', 'Detail Transaksi')
@section('sidebar-menu')
    <span class="menu-label">Menu Utama</span>
    <a href="{{ route('admin.dashboard') }}" class="menu-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <span class="menu-label">Manajemen</span>
    <a href="{{ route('admin.buku.index') }}" class="menu-item"><i class="fas fa-book"></i> Kelola Data Buku</a>
    <a href="{{ route('admin.anggota.index') }}" class="menu-item"><i class="fas fa-users"></i> Kelola Anggota</a>
    <a href="{{ route('admin.transaksi.index') }}" class="menu-item active"><i class="fas fa-exchange-alt"></i> Transaksi</a>
@endsection
@section('content')
<div style="max-width:700px;">
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-file-alt" style="color:#818cf8;margin-right:8px;"></i>Detail Transaksi</h3>
        <a href="{{ route('admin.transaksi.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
            <div>
                <div style="font-size:11px;color:#475569;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;">Kode Transaksi</div>
                <div style="font-family:monospace;font-size:16px;color:#818cf8;font-weight:700;">{{ $transaksi->kode_pinjam }}</div>
            </div>
            <div>
                <div style="font-size:11px;color:#475569;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;">Status</div>
                @php $s = $transaksi->status; @endphp
                @if($s === 'menunggu')
                    <span class="badge" style="background:#f59e0b;color:#000;font-size:13px;padding:6px 14px;border-radius:12px;">
                        <i class="fas fa-clock" style="margin-right:4px;"></i>Menunggu Persetujuan
                    </span>
                @elseif($s === 'dipinjam')
                    <span class="badge badge-warning" style="font-size:13px;padding:6px 14px;">Dipinjam</span>
                @elseif($s === 'terlambat')
                    <span class="badge badge-danger" style="font-size:13px;padding:6px 14px;">Terlambat</span>
                @elseif($s === 'dikembalikan')
                    <span class="badge badge-success" style="font-size:13px;padding:6px 14px;">Dikembalikan</span>
                @elseif($s === 'ditolak')
                    <span class="badge badge-danger" style="background:#7f1d1d;font-size:13px;padding:6px 14px;">
                        <i class="fas fa-times-circle" style="margin-right:4px;"></i>Ditolak
                    </span>
                @endif
            </div>
        </div>
        <hr style="border-color:#2d3748;margin:20px 0;">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
            <div>
                <div style="font-size:11px;color:#475569;margin-bottom:4px;">ANGGOTA</div>
                <div style="font-weight:600;color:#e2e8f0;">{{ $transaksi->user->name }}</div>
                <div style="font-size:12px;color:#64748b;">{{ $transaksi->user->no_anggota }} · {{ $transaksi->user->kelas }}</div>
            </div>
            <div>
                <div style="font-size:11px;color:#475569;margin-bottom:4px;">BUKU</div>
                <div style="font-weight:600;color:#e2e8f0;">{{ $transaksi->buku->judul }}</div>
                <div style="font-size:12px;color:#64748b;">{{ $transaksi->buku->pengarang }}</div>
            </div>
            <div>
                <div style="font-size:11px;color:#475569;margin-bottom:4px;">TGL PINJAM</div>
                <div style="color:#e2e8f0;">{{ $transaksi->tanggal_pinjam->format('d F Y') }}</div>
            </div>
            <div>
                <div style="font-size:11px;color:#475569;margin-bottom:4px;">BATAS KEMBALI</div>
                <div style="color:#e2e8f0;">{{ $transaksi->tanggal_kembali_rencana->format('d F Y') }}</div>
            </div>
            @if($transaksi->tanggal_kembali_aktual)
            <div>
                <div style="font-size:11px;color:#475569;margin-bottom:4px;">TGL KEMBALI AKTUAL</div>
                <div style="color:#10b981;">{{ $transaksi->tanggal_kembali_aktual->format('d F Y') }}</div>
            </div>
            @endif
            @php
                $dendaShow = $transaksi->denda;
                if ($transaksi->status === 'terlambat' && !$transaksi->tanggal_kembali_aktual) {
                    $h = (int) \Carbon\Carbon::parse($transaksi->tanggal_kembali_rencana)->diffInDays(now(), false);
                    $dendaShow = $h > 0 ? $h * 1000 : $transaksi->denda;
                }
            @endphp
            @if($dendaShow > 0)
            <div>
                <div style="font-size:11px;color:#475569;margin-bottom:4px;">DENDA
                    @if($transaksi->status === 'terlambat' && !$transaksi->tanggal_kembali_aktual)
                        <span style="color:#f59e0b;font-size:10px;">(estimasi)</span>
                    @endif
                </div>
                <div style="color:#ef4444;font-weight:700;font-size:16px;">Rp {{ number_format($dendaShow, 0, ',', '.') }}</div>
            </div>
            @endif
        </div>

        {{-- Action Buttons --}}
        @if($transaksi->status === 'menunggu')
        <div style="margin-top:20px;padding-top:20px;border-top:1px solid #2d3748;display:flex;justify-content:flex-end;gap:10px;">
            <form method="POST" action="{{ route('admin.transaksi.reject', $transaksi) }}" onsubmit="return confirm('Tolak permintaan ini?')">
                @csrf
                <button type="submit" class="btn btn-danger"><i class="fas fa-times"></i> Tolak</button>
            </form>
            <form method="POST" action="{{ route('admin.transaksi.approve', $transaksi) }}" onsubmit="return confirm('Setujui permintaan ini?')">
                @csrf
                <button type="submit" class="btn btn-success"><i class="fas fa-check"></i> Setujui Peminjaman</button>
            </form>
        </div>
        @elseif(in_array($transaksi->status, ['dipinjam', 'terlambat']) && !$transaksi->tanggal_kembali_aktual)
        <div style="margin-top:20px;padding-top:20px;border-top:1px solid #2d3748;">
            <div style="font-size:12px;color:#64748b;margin-bottom:12px;">
                <i class="fas fa-calculator" style="color:#818cf8;margin-right:6px;"></i>
                <strong style="color:#e2e8f0;">Proses Pengembalian</strong> — 
                isi tanggal aktual user mengembalikan buku. Denda otomatis dihitung jika lewat batas kembali.
            </div>
            <form method="POST" action="{{ route('admin.transaksi.kembalikan', $transaksi) }}"
                  onsubmit="return confirm('Proses pengembalian dengan tanggal ini?')">
                @csrf
                <div style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
                    <div>
                        <label style="font-size:11px;color:#475569;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:6px;">
                            Tanggal Kembali Aktual
                        </label>
                        <input type="date"
                            name="tanggal_kembali_aktual"
                            class="form-control"
                            value="{{ now()->format('Y-m-d') }}"
                            required
                            style="width:200px;"
                            oninput="hitungDenda(this.value)">
                    </div>
                    <div id="preview-denda" style="padding:10px 16px;background:#161b27;border:1px solid #2d3748;border-radius:8px;min-width:180px;">
                        <div style="font-size:10px;color:#475569;text-transform:uppercase;">Estimasi Denda</div>
                        <div id="denda-val" style="font-size:18px;font-weight:700;color:#10b981;margin-top:2px;">Rp 0</div>
                        <div id="denda-ket" style="font-size:10px;color:#64748b;">Tepat waktu</div>
                    </div>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-undo"></i> Konfirmasi Pengembalian
                    </button>
                </div>
            </form>
        </div>
        @endif
    </div>
</div>
</div>
@push('scripts')
<script>
const batasKembali = new Date('{{ $transaksi->tanggal_kembali_rencana->format('Y-m-d') }}');
batasKembali.setHours(0,0,0,0);

function hitungDenda(tglAktual) {
    if (!tglAktual) return;
    const aktual = new Date(tglAktual);
    aktual.setHours(0,0,0,0);
    const selisih = Math.floor((aktual - batasKembali) / (1000 * 60 * 60 * 24));
    const dendaEl = document.getElementById('denda-val');
    const ketEl   = document.getElementById('denda-ket');
    if (selisih > 0) {
        const denda = selisih * 1000;
        dendaEl.textContent = 'Rp ' + denda.toLocaleString('id-ID');
        dendaEl.style.color = '#ef4444';
        ketEl.textContent   = selisih + ' hari terlambat';
        ketEl.style.color   = '#f59e0b';
    } else {
        dendaEl.textContent = 'Rp 0';
        dendaEl.style.color = '#10b981';
        ketEl.textContent   = selisih === 0 ? 'Tepat waktu' : 'Lebih awal ' + Math.abs(selisih) + ' hari';
        ketEl.style.color   = '#64748b';
    }
}
// Hitung saat load
hitungDenda(document.querySelector('[name=tanggal_kembali_aktual]')?.value);
</script>
@endpush
@endsection
