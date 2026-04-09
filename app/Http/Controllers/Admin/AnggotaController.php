<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'siswa');
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('no_anggota', 'like', '%' . $request->search . '%')
                  ->orWhere('kelas', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }
        $anggota = $query->latest()->paginate(10);
        return view('admin.anggota.index', compact('anggota'));
    }

    public function create()
    {
        return view('admin.anggota.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
            'kelas'    => 'required|string|max:50',
            'no_hp'    => 'nullable|string|max:20',
        ]);

        $noAnggota = 'SIS-' . str_pad(User::where('role','siswa')->count() + 1, 4, '0', STR_PAD_LEFT);
        User::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'role'       => 'siswa',
            'no_anggota' => $noAnggota,
            'kelas'      => $request->kelas,
            'no_hp'      => $request->no_hp,
            'status'     => 'aktif',
        ]);

        return redirect()->route('admin.anggota.index')->with('success', 'Anggota berhasil ditambahkan!');
    }

    public function edit(User $anggota)
    {
        return view('admin.anggota.edit', compact('anggota'));
    }

    public function update(Request $request, User $anggota)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:users,email,' . $anggota->id,
            'kelas'  => 'required|string|max:50',
            'no_hp'  => 'nullable|string|max:20',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $data = $request->only('name', 'email', 'kelas', 'no_hp', 'status');
        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }
        $anggota->update($data);

        return redirect()->route('admin.anggota.index')->with('success', 'Anggota berhasil diperbarui!');
    }

    public function destroy(User $anggota)
    {
        $anggota->delete();
        return redirect()->route('admin.anggota.index')->with('success', 'Anggota berhasil dihapus!');
    }
}
