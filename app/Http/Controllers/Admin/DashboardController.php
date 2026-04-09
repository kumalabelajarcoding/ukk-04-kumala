<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuku     = Buku::count();
        $totalAnggota  = User::where('role', 'siswa')->count();
        $totalPinjam   = Peminjaman::where('status', 'dipinjam')->count();
        $totalTerlambat = Peminjaman::where('status', 'terlambat')->count();
        $recentPeminjaman = Peminjaman::with(['user', 'buku'])->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalBuku', 'totalAnggota', 'totalPinjam', 'totalTerlambat', 'recentPeminjaman'
        ));
    }
}
