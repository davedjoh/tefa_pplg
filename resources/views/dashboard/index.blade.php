@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan data sistem peminjaman')

@section('content')

<div class="stats">
    <div class="stat">
        <div class="stat-num">{{ $totalPengguna }}</div>
        <div class="stat-label">Total Pengguna</div>
        @if(Auth::user()->isAdmin())
            <a href="{{ route('pengguna.index') }}" class="stat-link">Lihat semua →</a>
        @endif
    </div>
    <div class="stat">
        <div class="stat-num">{{ $totalPeralatan }}</div>
        <div class="stat-label">Total Peralatan</div>
        @if(Auth::user()->isAdmin())
            <a href="{{ route('peralatan.index') }}" class="stat-link">Lihat semua →</a>
        @endif
    </div>
    <div class="stat">
        <div class="stat-num">{{ $sedangDipinjam }}</div>
        <div class="stat-label">Sedang Dipinjam</div>
        <a href="{{ route('peminjaman.index') }}?status=Dipinjam" class="stat-link">Lihat semua →</a>
    </div>
    <div class="stat">
        <div class="stat-num">{{ $sudahDikembalikan }}</div>
        <div class="stat-label">Sudah Dikembalikan</div>
        <a href="{{ route('peminjaman.index') }}?status=Dikembalikan" class="stat-link">Lihat semua →</a>
    </div>
</div>

<div class="g-2-3">

    {{-- Peminjaman terbaru --}}
    <div class="card">
        <div class="card-hd">
            <div>
                <div class="card-title">Peminjaman Terbaru</div>
                <div class="card-sub">5 transaksi terakhir</div>
            </div>
            <a href="{{ route('peminjaman.index') }}" class="btn btn-outline btn-sm">Lihat Semua</a>
        </div>
        <div class="tbl-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Peralatan</th>
                        <th>Tgl Pinjam</th>
                        <th style="text-align:center;">Jml</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamanterbaru as $p)
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:9px;">
                                    <div class="av">{{ strtoupper(substr($p->pengguna->nama,0,1)) }}</div>
                                    <div>
                                        <div style="font-weight:500;">{{ $p->pengguna->nama }}</div>
                                        <div style="font-size:11.5px;color:var(--tx-3);">{{ $p->pengguna->kelas }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="font-weight:500;">{{ $p->peralatan->nama_peralatan }}</div>
                                <div style="font-size:11.5px;color:var(--tx-3);">{{ $p->peralatan->kategori }}</div>
                            </td>
                            <td style="color:var(--tx-2);font-size:12.5px;">{{ $p->tanggal_pinjam->format('d M Y') }}</td>
                            <td style="text-align:center;font-weight:600;">{{ $p->jumlah_pinjam }}</td>
                            <td>
                                @if($p->status === 'Dipinjam')
                                    <span class="badge b-dipinjam">Dipinjam</span>
                                @else
                                    <span class="badge b-kembali">Dikembalikan</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><div class="empty"><i class="fa-solid fa-inbox"></i><p>Belum ada data</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Right sidebar --}}
    <div style="display:flex;flex-direction:column;gap:14px;">

        {{-- Stok hampir habis --}}
        <div class="card">
            <div class="card-hd">
                <div>
                    <div class="card-title">Stok Hampir Habis</div>
                    <div class="card-sub">Stok ≤ 3 unit</div>
                </div>
            </div>
            <div style="padding:12px 14px;">
                @forelse($peralatanTerbatas as $p)
                    <div style="display:flex;align-items:center;justify-content:space-between;padding:9px 11px;background:#fdf2f2;border:1px solid #f5c2c0;border-radius:6px;margin-bottom:7px;">
                        <div>
                            <div style="font-size:13px;font-weight:500;">{{ $p->nama_peralatan }}</div>
                            <div style="font-size:11.5px;color:var(--tx-3);">{{ $p->kategori }}</div>
                        </div>
                        <span style="font-size:13px;font-weight:700;color:#8b2a28;">{{ $p->jumlah_stok }} unit</span>
                    </div>
                @empty
                    <div style="text-align:center;padding:20px 0;color:var(--tx-3);">
                        <i class="fa-solid fa-circle-check" style="color:#2a6b4a;font-size:22px;margin-bottom:7px;display:block;"></i>
                        <p style="font-size:12.5px;">Semua stok aman</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Ringkasan --}}
        <div class="card" style="padding:18px 20px;">
            <div style="font-size:13px;font-weight:600;margin-bottom:13px;">Ringkasan</div>
            <div style="display:flex;flex-direction:column;gap:9px;">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:12.5px;color:var(--tx-2);">Total peminjaman</span>
                    <span style="font-weight:700;">{{ $totalPeminjaman }}</span>
                </div>
                <div style="height:1px;background:var(--border-lt);"></div>
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:12.5px;color:var(--tx-2);">Aktif sekarang</span>
                    <span style="font-weight:700;color:#a0540f;">{{ $sedangDipinjam }}</span>
                </div>
                <div style="height:1px;background:var(--border-lt);"></div>
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:12.5px;color:var(--tx-2);">Sudah kembali</span>
                    <span style="font-weight:700;color:#2a6b4a;">{{ $sudahDikembalikan }}</span>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
