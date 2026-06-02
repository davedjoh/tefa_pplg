<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\Peralatan;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $isAdmin = Auth::user()->isAdmin();
        $penggunaId = Auth::user()->pengguna?->id ?? 0;

        $totalPengguna    = Pengguna::count();
        $totalPeralatan   = Peralatan::count();
        
        $peminjamanQuery = Peminjaman::query();
        if (!$isAdmin) {
            $peminjamanQuery->where('pengguna_id', $penggunaId);
        }

        $totalPeminjaman  = (clone $peminjamanQuery)->count();
        $sedangDipinjam   = (clone $peminjamanQuery)->where('status', 'Dipinjam')->count();
        $sudahDikembalikan = (clone $peminjamanQuery)->where('status', 'Dikembalikan')->count();

        $peralatanTerbatas = Peralatan::where('jumlah_stok', '<=', 3)->get();

        $peminjamanterbaru = $peminjamanQuery->with(['pengguna', 'peralatan'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalPengguna',
            'totalPeralatan',
            'totalPeminjaman',
            'sedangDipinjam',
            'sudahDikembalikan',
            'peralatanTerbatas',
            'peminjamanterbaru'
        ));
    }
}
