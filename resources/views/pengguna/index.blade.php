@extends('layouts.app')
@section('title', 'Data Pengguna')
@section('page-title', 'Pengguna')
@section('page-subtitle', 'Data pengguna sistem peminjaman')

@section('content')
<div class="card">
    <div class="card-hd">
        <form class="fbar" method="GET">
            <div class="iw">
                <i class="fa-solid fa-magnifying-glass ii"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari nama, kelas..." class="finput fw-200" style="padding-left:32px;">
            </div>
            <select name="kelas" class="finput fw-145">
                <option value="">Semua Kelas</option>
                @foreach($kelasList as $k)
                    <option value="{{ $k }}" {{ request('kelas')==$k ? 'selected':'' }}>{{ $k }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            @if(request()->hasAny(['search','kelas']))
                <a href="{{ route('pengguna.index') }}" class="btn btn-outline btn-sm">Reset</a>
            @endif
        </form>
        <a href="{{ route('pengguna.create') }}" class="btn btn-green">
            <i class="fa-solid fa-plus"></i> Tambah
        </a>
    </div>

    <div class="tbl-wrap">
        <table>
            <thead>
                <tr>
                    <th style="width:36px;">#</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Jurusan</th>
                    <th>No. HP</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengguna as $item)
                    <tr>
                        <td style="color:var(--tx-3);font-size:12px;">
                            {{ $loop->iteration + ($pengguna->currentPage()-1) * $pengguna->perPage() }}
                        </td>
                        <td>
                            <div style="display:flex;align-items:center;gap:9px;">
                                <div class="av">{{ strtoupper(substr($item->nama,0,1)) }}</div>
                                <span style="font-weight:500;">{{ $item->nama }}</span>
                            </div>
                        </td>
                        <td style="font-size:12.5px;">{{ $item->kelas }}</td>
                        <td style="font-size:12.5px;color:var(--tx-2);">{{ $item->jurusan }}</td>
                        <td style="font-size:12.5px;color:var(--tx-2);">{{ $item->no_hp ?? '—' }}</td>
                        <td>
                            <div class="acts" style="justify-content:center;">
                                <a href="{{ route('pengguna.show', $item) }}" class="btn btn-sm btn-act btn-icon" title="Detail">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="{{ route('pengguna.edit', $item) }}" class="btn btn-sm btn-act-warn btn-icon" title="Edit">
                                    <i class="fa-solid fa-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('pengguna.destroy', $item) }}"
                                      onsubmit="return confirm('Hapus pengguna {{ $item->nama }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-act-del btn-icon" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6"><div class="empty"><i class="fa-solid fa-users-slash"></i><p>Tidak ada data pengguna</p></div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($pengguna->hasPages())
        <div class="pg-wrap">{{ $pengguna->links() }}</div>
    @endif
</div>
@endsection
