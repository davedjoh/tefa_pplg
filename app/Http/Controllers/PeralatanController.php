<?php

namespace App\Http\Controllers;

use App\Models\Peralatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PeralatanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peralatan::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_peralatan', 'like', "%$search%")
                  ->orWhere('kategori', 'like', "%$search%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }

        $peralatan = $query->latest()->paginate(10)->withQueryString();
        $kategoriList = Peralatan::select('kategori')->distinct()->pluck('kategori');

        return view('peralatan.index', compact('peralatan', 'kategoriList'));
    }

    public function create()
    {
        return view('peralatan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_peralatan' => 'required|string|max:100',
            'kategori'       => 'required|string|max:50',
            'jumlah_stok'    => 'required|integer|min:0',
            'kondisi'        => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'foto'           => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'nama_peralatan.required' => 'Nama peralatan wajib diisi.',
            'kategori.required'       => 'Kategori wajib diisi.',
            'jumlah_stok.required'    => 'Jumlah stok wajib diisi.',
            'kondisi.required'        => 'Kondisi wajib dipilih.',
            'foto.image'              => 'File harus berupa gambar.',
            'foto.max'                => 'Ukuran foto maksimal 2MB.',
        ]);

        $data = $request->only('nama_peralatan', 'kategori', 'jumlah_stok', 'kondisi');

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $namaFoto = time() . '_' . $foto->getClientOriginalName();
            $foto->storeAs('public/peralatan', $namaFoto);
            $data['foto'] = $namaFoto;
        }

        Peralatan::create($data);

        return redirect()->route('peralatan.index')->with('success', 'Peralatan berhasil ditambahkan!');
    }

    public function show(Peralatan $peralatan)
    {
        $peralatan->load('peminjaman.pengguna');
        return view('peralatan.show', compact('peralatan'));
    }

    public function edit(Peralatan $peralatan)
    {
        return view('peralatan.edit', compact('peralatan'));
    }

    public function update(Request $request, Peralatan $peralatan)
    {
        $request->validate([
            'nama_peralatan' => 'required|string|max:100',
            'kategori'       => 'required|string|max:50',
            'jumlah_stok'    => 'required|integer|min:0',
            'kondisi'        => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'foto'           => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'nama_peralatan.required' => 'Nama peralatan wajib diisi.',
            'kategori.required'       => 'Kategori wajib diisi.',
            'jumlah_stok.required'    => 'Jumlah stok wajib diisi.',
            'kondisi.required'        => 'Kondisi wajib dipilih.',
        ]);

        $data = $request->only('nama_peralatan', 'kategori', 'jumlah_stok', 'kondisi');

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($peralatan->foto) {
                Storage::delete('public/peralatan/' . $peralatan->foto);
            }
            $foto = $request->file('foto');
            $namaFoto = time() . '_' . $foto->getClientOriginalName();
            $foto->storeAs('public/peralatan', $namaFoto);
            $data['foto'] = $namaFoto;
        }

        $peralatan->update($data);

        return redirect()->route('peralatan.index')->with('success', 'Data peralatan berhasil diubah!');
    }

    public function destroy(Peralatan $peralatan)
    {
        if ($peralatan->foto) {
            Storage::delete('public/peralatan/' . $peralatan->foto);
        }
        $peralatan->delete();
        return redirect()->route('peralatan.index')->with('success', 'Peralatan berhasil dihapus!');
    }
}
