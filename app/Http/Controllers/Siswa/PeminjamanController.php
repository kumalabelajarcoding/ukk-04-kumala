<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    // Catalog / browse books
    public function katalog(Request $request)
    {
        $query = Buku::query();
        if ($request->search) {
            $query->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('pengarang', 'like', '%' . $request->search . '%')
                  ->orWhere('kode_buku', 'like', '%' . $request->search . '%');
        }
        if ($request->kategori) {
            $query->where('kategori', $request->kategori);
        }
        $buku     = $query->latest()->paginate(12);
        $kategoris = Buku::distinct()->pluck('kategori');
        return view('siswa.katalog', compact('buku', 'kategoris'));
    }

    // Show loan form for a specific book
    public function create(Buku $buku)
    {
        if ($buku->stok_tersedia <= 0) {
            return back()->with('error', 'Maaf, stok buku tidak tersedia saat ini.');
        }

        // Check if already borrowing the same book
        $existing = Peminjaman::where('user_id', Auth::id())
                               ->where('buku_id', $buku->id)
                               ->where('status', 'dipinjam')
                               ->first();
        if ($existing) {
            return back()->with('error', 'Anda sudah meminjam buku ini.');
        }

        return view('siswa.peminjaman.create', compact('buku'));
    }

    // Submit loan request
    public function store(Request $request)
    {
        $request->validate([
            'buku_id'     => 'required|exists:buku,id',
            'durasi_hari' => 'required|integer|min:1|max:14',
        ]);

        $buku = Buku::findOrFail($request->buku_id);
        if ($buku->stok_tersedia <= 0) {
            return back()->withErrors(['buku_id' => 'Stok tidak tersedia.']);
        }

        $durasi     = (int) $request->durasi_hari;
        $kode       = 'TRX-' . date('Ymd') . '-' . str_pad(Peminjaman::count() + 1, 4, '0', STR_PAD_LEFT);
        $tglPinjam  = Carbon::today();
        $tglRencana = $tglPinjam->copy()->addDays($durasi);

        Peminjaman::create([
            'kode_pinjam'             => $kode,
            'user_id'                 => Auth::id(),
            'buku_id'                 => $request->buku_id,
            'tanggal_pinjam'          => $tglPinjam,
            'tanggal_kembali_rencana' => $tglRencana,
            'durasi_hari'             => $durasi,
            'status'                  => 'menunggu',
        ]);

        // Stok TIDAK dikurangi di sini — hanya berkurang saat admin approve
        return redirect()->route('siswa.peminjaman.riwayat')->with('success', 'Permintaan peminjaman berhasil dikirim! Menunggu persetujuan admin.');
    }

    // Loan history
    public function riwayat(Request $request)
    {
        // Auto-update overdue hanya untuk status dipinjam
        $overdue = Peminjaman::where('user_id', Auth::id())
            ->where('status', 'dipinjam')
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

        $query = Peminjaman::where('user_id', Auth::id())->with('buku');
        if ($request->status) {
            $query->where('status', $request->status);
        }
        $peminjaman = $query->latest()->paginate(10);
        return view('siswa.peminjaman.riwayat', compact('peminjaman'));
    }

    // Return a book – HANYA ADMIN yang bisa proses pengembalian
    public function kembalikan(Peminjaman $peminjaman)
    {
        abort(403, 'Pengembalian buku hanya dapat diproses oleh Admin.');
    }
}
