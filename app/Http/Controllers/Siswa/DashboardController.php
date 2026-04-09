<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user          = Auth::user();
        $totalPinjam   = Peminjaman::where('user_id', $user->id)->where('status', 'dipinjam')->count();
        $totalSelesai  = Peminjaman::where('user_id', $user->id)->whereIn('status', ['dikembalikan', 'terlambat'])->count();
        $totalBuku     = Buku::count();
        $recentPinjam  = Peminjaman::where('user_id', $user->id)->where('status', 'dipinjam')->with('buku')->latest()->take(3)->get();
        $bukuPopuler   = Buku::withCount('peminjaman')->orderByDesc('peminjaman_count')->take(4)->get();

        return view('siswa.dashboard', compact(
            'totalPinjam', 'totalSelesai', 'totalBuku', 'recentPinjam', 'bukuPopuler'
        ));
    }
}
