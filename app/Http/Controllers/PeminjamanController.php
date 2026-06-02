<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Pengguna;
use App\Models\Peralatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['pengguna', 'peralatan']);

        if (!Auth::user()->isAdmin()) {
            $penggunaId = Auth::user()->pengguna?->id ?? 0;
            $query->where('pengguna_id', $penggunaId);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('pengguna', function ($q) use ($search) {
                $q->where('nama', 'like', "%$search%");
            })->orWhereHas('peralatan', function ($q) use ($search) {
                $q->where('nama_peralatan', 'like', "%$search%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_pinjam', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_pinjam', '<=', $request->tanggal_sampai);
        }

        $peminjaman = $query->latest()->paginate(10)->withQueryString();

        return view('peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        if (Auth::user()->isAdmin()) {
            $pengguna = Pengguna::orderBy('nama')->get();
        } else {
            $penggunaId = Auth::user()->pengguna?->id ?? 0;
            $pengguna = Pengguna::where('id', $penggunaId)->get();
        }

        $peralatan = Peralatan::where('jumlah_stok', '>', 0)->orderBy('nama_peralatan')->get();
        return view('peminjaman.create', compact('pengguna', 'peralatan'));
    }

    public function store(Request $request)
    {
        // For non-admin, force the pengguna_id to be their own ID
        if (!Auth::user()->isAdmin()) {
            $request->merge(['pengguna_id' => Auth::user()->pengguna?->id ?? 0]);
        }

        $request->validate([
            'pengguna_id'    => 'required|exists:pengguna,id',
            'peralatan_id'   => 'required|exists:peralatan,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali'=> 'required|date|after_or_equal:tanggal_pinjam',
            'jumlah_pinjam'  => 'required|integer|min:1',
        ], [
            'pengguna_id.required'     => 'Pengguna wajib dipilih.',
            'peralatan_id.required'    => 'Peralatan wajib dipilih.',
            'tanggal_pinjam.required'  => 'Tanggal pinjam wajib diisi.',
            'tanggal_kembali.required' => 'Tanggal kembali wajib diisi.',
            'tanggal_kembali.after_or_equal' => 'Tanggal kembali harus sama atau setelah tanggal pinjam.',
            'jumlah_pinjam.required'   => 'Jumlah pinjam wajib diisi.',
            'jumlah_pinjam.min'        => 'Jumlah pinjam minimal 1.',
        ]);

        // Cek stok
        $peralatan = Peralatan::findOrFail($request->peralatan_id);
        if ($request->jumlah_pinjam > $peralatan->jumlah_stok) {
            return back()->withErrors(['jumlah_pinjam' => 'Jumlah pinjam melebihi stok tersedia (' . $peralatan->jumlah_stok . ' unit).'])->withInput();
        }

        // Kurangi stok
        $peralatan->decrement('jumlah_stok', $request->jumlah_pinjam);

        Peminjaman::create([
            'pengguna_id'    => $request->pengguna_id,
            'peralatan_id'   => $request->peralatan_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali'=> $request->tanggal_kembali,
            'jumlah_pinjam'  => $request->jumlah_pinjam,
            'status'         => 'Dipinjam',
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dicatat!');
    }

    public function show(Peminjaman $peminjaman)
    {
        if (!Auth::user()->isAdmin() && $peminjaman->pengguna_id !== (Auth::user()->pengguna?->id ?? 0)) {
            abort(403, 'Anda tidak memiliki akses ke data peminjaman ini.');
        }

        $peminjaman->load(['pengguna', 'peralatan']);
        return view('peminjaman.show', compact('peminjaman'));
    }

    public function edit(Peminjaman $peminjaman)
    {
        $pengguna  = Pengguna::orderBy('nama')->get();
        $peralatan = Peralatan::orderBy('nama_peralatan')->get();
        return view('peminjaman.edit', compact('peminjaman', 'pengguna', 'peralatan'));
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'pengguna_id'    => 'required|exists:pengguna,id',
            'peralatan_id'   => 'required|exists:peralatan,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali'=> 'required|date|after_or_equal:tanggal_pinjam',
            'jumlah_pinjam'  => 'required|integer|min:1',
            'status'         => 'required|in:Dipinjam,Dikembalikan',
        ]);

        $statusLama = $peminjaman->status;
        $statusBaru = $request->status;

        // Jika status berubah jadi Dikembalikan, kembalikan stok
        if ($statusLama === 'Dipinjam' && $statusBaru === 'Dikembalikan') {
            $peminjaman->peralatan->increment('jumlah_stok', $peminjaman->jumlah_pinjam);
        }

        $peminjaman->update([
            'pengguna_id'    => $request->pengguna_id,
            'peralatan_id'   => $request->peralatan_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali'=> $request->tanggal_kembali,
            'jumlah_pinjam'  => $request->jumlah_pinjam,
            'status'         => $request->status,
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil diubah!');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        // Kembalikan stok jika masih dipinjam
        if ($peminjaman->status === 'Dipinjam') {
            $peminjaman->peralatan->increment('jumlah_stok', $peminjaman->jumlah_pinjam);
        }
        $peminjaman->delete();
        return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil dihapus!');
    }

    public function kembalikan(Peminjaman $peminjaman)
    {
        if ($peminjaman->status === 'Dipinjam') {
            $peminjaman->peralatan->increment('jumlah_stok', $peminjaman->jumlah_pinjam);
            $peminjaman->update(['status' => 'Dikembalikan']);
            return redirect()->back()->with('success', 'Peralatan berhasil dikembalikan!');
        }
        return redirect()->back()->with('error', 'Peminjaman ini sudah dikembalikan.');
    }
}
