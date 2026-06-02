@extends('layouts.app')
@section('title', 'Detail Pengguna')
@section('page-title', 'Detail Pengguna')
@section('page-subtitle', $pengguna->nama)

@section('content')
<div style="max-width:640px;display:flex;flex-direction:column;gap:16px;">

    <div class="card" style="padding:22px 24px;">
        <div style="display:flex;align-items:center;gap:14px;margin-bottom:20px;">
            <div class="av av-lg">{{ strtoupper(substr($pengguna->nama,0,1)) }}</div>
            <div>
                <div style="font-size:16px;font-weight:600;">{{ $pengguna->nama }}</div>
                <div style="font-size:12.5px;color:var(--tx-2);margin-top:2px;">{{ $pengguna->kelas }} &bull; {{ $pengguna->jurusan }}</div>
            </div>
        </div>

        <div class="dgrid">
            <div class="di"><div class="dl">Kelas</div><div class="dv">{{ $pengguna->kelas }}</div></div>
            <div class="di"><div class="dl">Jurusan</div><div class="dv">{{ $pengguna->jurusan }}</div></div>
            <div class="di"><div class="dl">No. HP</div><div class="dv">{{ $pengguna->no_hp ?? '—' }}</div></div>
            <div class="di"><div class="dl">Total Peminjaman</div><div class="dv">{{ $pengguna->peminjaman->count() }} kali</div></div>
        </div>

        <div style="display:flex;gap:8px;margin-top:18px;">
            <a href="{{ route('pengguna.edit', $pengguna) }}" class="btn btn-act-warn">
                <i class="fa-solid fa-pencil"></i> Edit
            </a>
            <a href="{{ route('pengguna.index') }}" class="btn btn-outline">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-hd">
            <div>
                <div class="card-title">Riwayat Peminjaman</div>
                <div class="card-sub">{{ $pengguna->peminjaman->count() }} transaksi</div>
            </div>
        </div>
        <div class="tbl-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Peralatan</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th style="text-align:center;">Jml</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengguna->peminjaman as $p)
                        <tr>
                            <td style="font-weight:500;">{{ $p->peralatan->nama_peralatan }}</td>
                            <td style="font-size:12.5px;color:var(--tx-2);">{{ $p->tanggal_pinjam->format('d M Y') }}</td>
                            <td style="font-size:12.5px;color:var(--tx-2);">{{ $p->tanggal_kembali->format('d M Y') }}</td>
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
                        <tr><td colspan="5"><div class="empty" style="padding:28px;"><i class="fa-solid fa-inbox"></i><p>Belum ada riwayat</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
