@extends('layouts.app')
@section('title', 'Data Peminjaman')
@section('page-title', 'Peminjaman')
@section('page-subtitle', 'Riwayat peminjaman peralatan lab')

@section('content')
<div class="card">
    <div class="card-hd">
        <form class="fbar" method="GET">
            <div class="iw">
                <i class="fa-solid fa-magnifying-glass ii"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari nama / peralatan..." class="finput fw-200" style="padding-left:32px;">
            </div>
            <select name="status" class="finput fw-145">
                <option value="">Semua Status</option>
                <option value="Dipinjam"     {{ request('status')=='Dipinjam'     ? 'selected':'' }}>Dipinjam</option>
                <option value="Dikembalikan" {{ request('status')=='Dikembalikan' ? 'selected':'' }}>Dikembalikan</option>
            </select>
            <input type="date" name="tanggal_dari"   value="{{ request('tanggal_dari') }}"   class="finput fw-145" title="Dari tanggal">
            <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}" class="finput fw-145" title="Sampai tanggal">
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            @if(request()->hasAny(['search','status','tanggal_dari','tanggal_sampai']))
                <a href="{{ route('peminjaman.index') }}" class="btn btn-outline btn-sm">Reset</a>
            @endif
        </form>

        <a href="{{ route('peminjaman.create') }}" class="btn btn-green">
            <i class="fa-solid fa-plus"></i> Tambah
        </a>
    </div>

    <div class="tbl-wrap">
        <table>
            <thead>
                <tr>
                    <th style="width:36px;">#</th>
                    <th>Peminjam</th>
                    <th>Peralatan</th>
                    <th style="text-align:center;">Jml</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjaman as $item)
                    <tr>
                        <td style="color:var(--tx-3);font-size:12px;">
                            {{ $loop->iteration + ($peminjaman->currentPage()-1) * $peminjaman->perPage() }}
                        </td>
                        <td>
                            <div style="display:flex;align-items:center;gap:9px;">
                                <div class="av">{{ strtoupper(substr($item->pengguna->nama,0,1)) }}</div>
                                <div>
                                    <div style="font-weight:500;">{{ $item->pengguna->nama }}</div>
                                    <div style="font-size:11.5px;color:var(--tx-3);">{{ $item->pengguna->kelas }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="font-weight:500;">{{ $item->peralatan->nama_peralatan }}</div>
                            <div style="font-size:11.5px;color:var(--tx-3);">{{ $item->peralatan->kategori }}</div>
                        </td>
                        <td style="text-align:center;font-weight:600;">{{ $item->jumlah_pinjam }}</td>
                        <td style="color:var(--tx-2);font-size:12.5px;">{{ $item->tanggal_pinjam->format('d M Y') }}</td>
                        <td style="color:var(--tx-2);font-size:12.5px;">{{ $item->tanggal_kembali->format('d M Y') }}</td>
                        <td>
                            @if($item->status === 'Dipinjam')
                                <span class="badge b-dipinjam">Dipinjam</span>
                            @else
                                <span class="badge b-kembali">Dikembalikan</span>
                            @endif
                        </td>
                        <td>
                            <div class="acts" style="justify-content:center;">
                                @if(Auth::user()->isAdmin() && $item->status === 'Dipinjam')
                                    <form method="POST" action="{{ route('peminjaman.kembalikan', $item) }}"
                                          onsubmit="return confirm('Tandai sudah dikembalikan?')">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-act-return btn-icon" title="Kembalikan">
                                            <i class="fa-solid fa-rotate-left"></i>
                                        </button>
                                    </form>
                                @endif

                                <a href="{{ route('peminjaman.show', $item) }}" class="btn btn-sm btn-act btn-icon" title="Detail">
                                    <i class="fa-solid fa-eye"></i>
                                </a>

                                @if(Auth::user()->isAdmin() && $item->status === 'Dipinjam')
                                    <a href="{{ route('peminjaman.edit', $item) }}" class="btn btn-sm btn-act-warn btn-icon" title="Edit">
                                        <i class="fa-solid fa-pencil"></i>
                                    </a>
                                @endif

                                @if(Auth::user()->isAdmin())
                                    <form method="POST" action="{{ route('peminjaman.destroy', $item) }}"
                                          onsubmit="return confirm('Hapus data peminjaman ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-act-del btn-icon" title="Hapus">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8"><div class="empty"><i class="fa-solid fa-clipboard-list"></i><p>Tidak ada data peminjaman</p></div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($peminjaman->hasPages())
        <div class="pg-wrap">{{ $peminjaman->links() }}</div>
    @endif
</div>
@endsection
