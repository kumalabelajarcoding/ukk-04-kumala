<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        // Auto-update overdue records: dipinjam tapi sudah lewat tanggal rencana
        $overdue = Peminjaman::where('status', 'dipinjam')
            ->whereDate('tanggal_kembali_rencana', '<', Carbon::today())
            ->get();

        foreach ($overdue as $item) {
            $tglRencana = Carbon::parse($item->tanggal_kembali_rencana);
            $selisih    = $tglRencana->diffInDays(Carbon::today(), false);
            $denda      = $selisih > 0 ? $selisih * 1000 : 0;
            $item->update([
                'status' => 'terlambat',
                'denda'  => $denda,
            ]);
        }

        $query = Peminjaman::with(['user', 'buku']);
        if ($request->search) {
            $query->whereHas('user', fn($q) => $q->where('name', 'like', '%'.$request->search.'%'))
                  ->orWhereHas('buku', fn($q) => $q->where('judul', 'like', '%'.$request->search.'%'))
                  ->orWhere('kode_pinjam', 'like', '%'.$request->search.'%');
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }
        $transaksi = $query->latest()->paginate(10);
        return view('admin.transaksi.index', compact('transaksi'));
    }

    public function create()
    {
        $anggota = User::where('role', 'siswa')->where('status', 'aktif')->get();
        $buku    = Buku::where('stok_tersedia', '>', 0)->get();
        return view('admin.transaksi.create', compact('anggota', 'buku'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'       => 'required|exists:users,id',
            'buku_id'       => 'required|exists:buku,id',
            'durasi_hari'   => 'required|integer|min:1|max:30',
        ]);

        $buku = Buku::findOrFail($request->buku_id);
        if ($buku->stok_tersedia <= 0) {
            return back()->withErrors(['buku_id' => 'Stok buku tidak tersedia.']);
        }

        $durasi = (int) $request->durasi_hari;
        $kode = 'TRX-' . date('Ymd') . '-' . str_pad(Peminjaman::count() + 1, 4, '0', STR_PAD_LEFT);
        $tglPinjam  = Carbon::today();
        $tglRencana = $tglPinjam->copy()->addDays($durasi);

        Peminjaman::create([
            'kode_pinjam'               => $kode,
            'user_id'                   => $request->user_id,
            'buku_id'                   => $request->buku_id,
            'tanggal_pinjam'            => $tglPinjam,
            'tanggal_kembali_rencana'   => $tglRencana,
            'durasi_hari'               => $durasi,
            'status'                    => 'dipinjam',
            'keterangan'                => $request->keterangan,
        ]);

        $buku->decrement('stok_tersedia');
        return redirect()->route('admin.transaksi.index')->with('success', 'Transaksi peminjaman berhasil dibuat!');
    }

    public function show(Peminjaman $transaksi)
    {
        $transaksi->load(['user', 'buku']);
        return view('admin.transaksi.show', compact('transaksi'));
    }

    // Admin edit tanggal batas kembali (untuk testing / koreksi)
    public function editTanggal(Request $request, Peminjaman $transaksi)
    {
        $request->validate([
            'tanggal_kembali_rencana' => 'required|date',
        ]);

        $transaksi->update([
            'tanggal_kembali_rencana' => $request->tanggal_kembali_rencana,
        ]);

        return redirect()->route('admin.transaksi.show', $transaksi)
            ->with('success', 'Batas kembali berhasil diubah!');
    }

    // Admin setujui permintaan peminjaman dari siswa
    public function approve(Peminjaman $transaksi)
    {
        if ($transaksi->status !== 'menunggu') {
            return back()->with('error', 'Transaksi sudah diproses.');
        }

        if ($transaksi->buku->stok_tersedia <= 0) {
            return back()->with('error', 'Stok buku tidak tersedia, tidak dapat disetujui.');
        }

        $transaksi->update(['status' => 'dipinjam']);
        $transaksi->buku->decrement('stok_tersedia');

        return redirect()->route('admin.transaksi.index')->with('success', 'Peminjaman berhasil disetujui!');
    }

    // Admin tolak permintaan peminjaman dari siswa
    public function reject(Peminjaman $transaksi)
    {
        if ($transaksi->status !== 'menunggu') {
            return back()->with('error', 'Transaksi sudah diproses.');
        }

        $transaksi->update(['status' => 'ditolak']);

        return redirect()->route('admin.transaksi.index')->with('success', 'Permintaan peminjaman ditolak.');
    }

    public function kembalikan(Request $request, Peminjaman $transaksi)
    {
        if (in_array($transaksi->status, ['dikembalikan']) || $transaksi->tanggal_kembali_aktual) {
            return back()->with('error', 'Buku sudah dikembalikan.');
        }

        // Gunakan tanggal yang diinput admin, atau hari ini jika tidak ada
        $tglKembali  = $request->tanggal_kembali_aktual
            ? Carbon::parse($request->tanggal_kembali_aktual)
            : Carbon::today();

        $tglRencana  = Carbon::parse($transaksi->tanggal_kembali_rencana);
        // Positif = terlambat, 0/negatif = tepat waktu atau lebih awal
        $hariLambat  = (int) $tglRencana->diffInDays($tglKembali, false);
        $denda       = 0;
        $status      = 'dikembalikan';

        if ($hariLambat > 0) {
            $denda  = $hariLambat * 1000;
            $status = 'terlambat';
        }

        $transaksi->update([
            'tanggal_kembali_aktual' => $tglKembali,
            'status'                 => $status,
            'denda'                  => $denda,
        ]);

        $transaksi->buku->increment('stok_tersedia');

        $msg = 'Buku berhasil dikembalikan!';
        if ($denda > 0) {
            $msg .= ' Denda keterlambatan: Rp ' . number_format($denda, 0, ',', '.') . ' (' . $hariLambat . ' hari)';
        }
        return redirect()->route('admin.transaksi.index')->with('success', $msg);
    }

    public function destroy(Peminjaman $transaksi)
    {
        if (in_array($transaksi->status, ['dipinjam', 'terlambat'])) {
            $transaksi->buku->increment('stok_tersedia');
        }
        $transaksi->delete();
        return redirect()->route('admin.transaksi.index')->with('success', 'Transaksi berhasil dihapus!');
    }
}
