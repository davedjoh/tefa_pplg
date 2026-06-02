@extends('layouts.app')
@section('title', 'Detail Peralatan')
@section('page-title', 'Detail Peralatan')
@section('page-subtitle', $peralatan->nama_peralatan)

@section('content')
<div style="max-width:640px;display:flex;flex-direction:column;gap:16px;">

    <div class="card" style="padding:22px 24px;">
        <div style="display:flex;align-items:flex-start;gap:18px;margin-bottom:20px;flex-wrap:wrap;">
            @if($peralatan->foto)
                <img src="{{ asset('storage/peralatan/'.$peralatan->foto) }}"
                    style="width:88px;height:88px;object-fit:cover;border-radius:10px;border:1px solid var(--border);flex-shrink:0;">
            @else
                <div style="width:88px;height:88px;background:var(--bg);border-radius:10px;border:1px solid var(--border);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="fa-solid fa-box" style="font-size:28px;color:var(--tx-3);"></i>
                </div>
            @endif
            <div>
                <div style="font-size:17px;font-weight:600;margin-bottom:6px;">{{ $peralatan->nama_peralatan }}</div>
                <span class="badge b-tag">{{ $peralatan->kategori }}</span>
            </div>
        </div>

        <div class="dgrid">
            <div class="di">
                <div class="dl">Jumlah Stok</div>
                <div class="dv" style="color:{{ $peralatan->jumlah_stok<=3 ? '#8b2a28':'var(--tx-1)' }};">
                    {{ $peralatan->jumlah_stok }} unit
                </div>
                @if($peralatan->jumlah_stok<=3)
                    <div class="ds" style="color:#8b2a28;">Stok hampir habis</div>
                @endif
            </div>
            <div class="di">
                <div class="dl">Kondisi</div>
                <div class="dv">
                    @if($peralatan->kondisi==='Baik')
                        <span class="badge b-baik">Baik</span>
                    @elseif($peralatan->kondisi==='Rusak Ringan')
                        <span class="badge b-rusak-r">Rusak Ringan</span>
                    @else
                        <span class="badge b-rusak-b">Rusak Berat</span>
                    @endif
                </div>
            </div>
            <div class="di">
                <div class="dl">Ditambahkan</div>
                <div class="dv">{{ $peralatan->created_at->format('d M Y') }}</div>
            </div>
            <div class="di">
                <div class="dl">Total Dipinjam</div>
                <div class="dv">{{ $peralatan->peminjaman->count() }} kali</div>
            </div>
        </div>

        <div style="display:flex;gap:8px;margin-top:18px;">
            <a href="{{ route('peralatan.edit', $peralatan) }}" class="btn btn-act-warn">
                <i class="fa-solid fa-pencil"></i> Edit
            </a>
            <a href="{{ route('peralatan.index') }}" class="btn btn-outline">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-hd">
            <div>
                <div class="card-title">Riwayat Peminjaman</div>
                <div class="card-sub">{{ $peralatan->peminjaman->count() }} transaksi</div>
            </div>
        </div>
        <div class="tbl-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th style="text-align:center;">Jml</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peralatan->peminjaman as $p)
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:8px;">
                                    <div class="av" style="width:26px;height:26px;font-size:11px;">
                                        {{ strtoupper(substr($p->pengguna->nama,0,1)) }}
                                    </div>
                                    <span style="font-weight:500;">{{ $p->pengguna->nama }}</span>
                                </div>
                            </td>
                            <td style="font-size:12.5px;color:var(--tx-2);">{{ $p->tanggal_pinjam->format('d M Y') }}</td>
                            <td style="font-size:12.5px;color:var(--tx-2);">{{ $p->tanggal_kembali->format('d M Y') }}</td>
                            <td style="text-align:center;font-weight:600;">{{ $p->jumlah_pinjam }}</td>
                            <td>
                                @if($p->status==='Dipinjam')
                                    <span class="badge b-dipinjam">Dipinjam</span>
                                @else
                                    <span class="badge b-kembali">Dikembalikan</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><div class="empty" style="padding:28px;"><i class="fa-solid fa-inbox"></i><p>Belum ada riwayat</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
