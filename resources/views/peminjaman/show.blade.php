@extends('layouts.app')
@section('title', 'Detail Peminjaman')
@section('page-title', 'Detail Peminjaman')
@section('page-subtitle', 'Informasi lengkap peminjaman #{{ $peminjaman->id }}')

@section('content')
<div style="max-width:600px;">
    <div class="card">
        <div class="card-hd">
            <div>
                <div class="card-title">Peminjaman #{{ $peminjaman->id }}</div>
                <div class="card-sub">Dicatat {{ $peminjaman->created_at->format('d M Y, H:i') }}</div>
            </div>
            @if($peminjaman->status === 'Dipinjam')
                <span class="badge b-dipinjam" style="font-size:12px;padding:5px 12px;">Sedang Dipinjam</span>
            @else
                <span class="badge b-kembali" style="font-size:12px;padding:5px 12px;">Sudah Dikembalikan</span>
            @endif
        </div>

        <div style="padding:18px 20px;">
            <div class="dgrid">
                <div class="di">
                    <div class="dl">Peminjam</div>
                    <div class="dv">{{ $peminjaman->pengguna->nama }}</div>
                    <div class="ds">{{ $peminjaman->pengguna->kelas }} — {{ $peminjaman->pengguna->jurusan }}</div>
                    @if($peminjaman->pengguna->no_hp)
                        <div class="ds"><i class="fa-solid fa-phone" style="font-size:10px;"></i> {{ $peminjaman->pengguna->no_hp }}</div>
                    @endif
                </div>
                <div class="di">
                    <div class="dl">Peralatan</div>
                    <div class="dv">{{ $peminjaman->peralatan->nama_peralatan }}</div>
                    <div class="ds">{{ $peminjaman->peralatan->kategori }}</div>
                    <div class="ds" style="color:var(--coral);font-weight:600;">{{ $peminjaman->jumlah_pinjam }} unit</div>
                </div>
                <div class="di">
                    <div class="dl">Tanggal Pinjam</div>
                    <div class="dv">{{ $peminjaman->tanggal_pinjam->format('d F Y') }}</div>
                </div>
                <div class="di">
                    <div class="dl">Tanggal Kembali</div>
                    <div class="dv">{{ $peminjaman->tanggal_kembali->format('d F Y') }}</div>
                </div>
            </div>

            <div style="display:flex;gap:8px;margin-top:18px;flex-wrap:wrap;">
                @if(Auth::user()->isAdmin() && $peminjaman->status === 'Dipinjam')
                    <form method="POST" action="{{ route('peminjaman.kembalikan', $peminjaman) }}"
                          onsubmit="return confirm('Tandai sudah dikembalikan?')">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn btn-green">
                            <i class="fa-solid fa-rotate-left"></i> Tandai Dikembalikan
                        </button>
                    </form>
                    <a href="{{ route('peminjaman.edit', $peminjaman) }}" class="btn btn-act-warn">
                        <i class="fa-solid fa-pencil"></i> Edit
                    </a>
                @endif
                <a href="{{ route('peminjaman.index') }}" class="btn btn-outline">
                    <i class="fa-solid fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
