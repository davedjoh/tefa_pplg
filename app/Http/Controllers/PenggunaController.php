<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengguna::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%$search%")
                  ->orWhere('kelas', 'like', "%$search%")
                  ->orWhere('jurusan', 'like', "%$search%");
            });
        }

        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }

        $pengguna = $query->latest()->paginate(10)->withQueryString();

        $kelasList = Pengguna::select('kelas')->distinct()->pluck('kelas');

        return view('pengguna.index', compact('pengguna', 'kelasList'));
    }

    public function create()
    {
        return view('pengguna.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'    => 'required|string|max:100',
            'kelas'   => 'required|string|max:50',
            'jurusan' => 'required|string|max:100',
            'no_hp'   => 'nullable|string|max:20',
            'email'   => 'required|email|unique:users,email',
        ], [
            'nama.required'    => 'Nama wajib diisi.',
            'kelas.required'   => 'Kelas wajib diisi.',
            'jurusan.required' => 'Jurusan wajib diisi.',
            'email.required'   => 'Email wajib diisi.',
            'email.email'      => 'Format email tidak valid.',
            'email.unique'     => 'Email sudah terdaftar.',
        ]);

        $user = User::create([
            'name'     => $request->nama,
            'email'    => $request->email,
            'password' => Hash::make('user123'),
            'role'     => 'user',
        ]);

        $data = $request->only('nama', 'kelas', 'jurusan', 'no_hp');
        $data['user_id'] = $user->id;
        
        Pengguna::create($data);

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil ditambahkan!');
    }

    public function show(Pengguna $pengguna)
    {
        $pengguna->load('peminjaman.peralatan');
        return view('pengguna.show', compact('pengguna'));
    }

    public function edit(Pengguna $pengguna)
    {
        return view('pengguna.edit', compact('pengguna'));
    }

    public function update(Request $request, Pengguna $pengguna)
    {
        $request->validate([
            'nama'    => 'required|string|max:100',
            'kelas'   => 'required|string|max:50',
            'jurusan' => 'required|string|max:100',
            'no_hp'   => 'nullable|string|max:20',
            'email'   => ['required', 'email', Rule::unique('users', 'email')->ignore($pengguna->user_id)],
        ], [
            'nama.required'    => 'Nama wajib diisi.',
            'kelas.required'   => 'Kelas wajib diisi.',
            'jurusan.required' => 'Jurusan wajib diisi.',
            'email.required'   => 'Email wajib diisi.',
            'email.email'      => 'Format email tidak valid.',
            'email.unique'     => 'Email sudah terdaftar.',
        ]);

        $pengguna->update($request->only('nama', 'kelas', 'jurusan', 'no_hp'));
        
        if ($pengguna->user) {
            $pengguna->user->update([
                'name'  => $request->nama,
                'email' => $request->email,
            ]);
        }

        return redirect()->route('pengguna.index')->with('success', 'Data pengguna berhasil diubah!');
    }

    public function destroy(Pengguna $pengguna)
    {
        $user = $pengguna->user;
        $pengguna->delete();
        if ($user) {
            $user->delete();
        }
        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil dihapus!');
    }
}
