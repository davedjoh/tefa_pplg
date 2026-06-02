@extends('layouts.app')
@section('title', 'Data Peralatan')
@section('page-title', 'Peralatan')
@section('page-subtitle', 'Inventaris peralatan Lab TEFA PPLG')

@section('content')
<div class="card">
    <div class="card-hd">
        <form class="fbar" method="GET">
            <div class="iw">
                <i class="fa-solid fa-magnifying-glass ii"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari peralatan..." class="finput fw-200" style="padding-left:32px;">
            </div>
            <select name="kategori" class="finput fw-145">
                <option value="">Semua Kategori</option>
                @foreach($kategoriList as $k)
                    <option value="{{ $k }}" {{ request('kategori')==$k ? 'selected':'' }}>{{ $k }}</option>
                @endforeach
            </select>
            <select name="kondisi" class="finput fw-145">
                <option value="">Semua Kondisi</option>
                <option value="Baik"        {{ request('kondisi')=='Baik'        ? 'selected':'' }}>Baik</option>
                <option value="Rusak Ringan" {{ request('kondisi')=='Rusak Ringan' ? 'selected':'' }}>Rusak Ringan</option>
                <option value="Rusak Berat"  {{ request('kondisi')=='Rusak Berat'  ? 'selected':'' }}>Rusak Berat</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            @if(request()->hasAny(['search','kategori','kondisi']))
                <a href="{{ route('peralatan.index') }}" class="btn btn-outline btn-sm">Reset</a>
            @endif
        </form>
        <a href="{{ route('peralatan.create') }}" class="btn btn-green">
            <i class="fa-solid fa-plus"></i> Tambah
        </a>
    </div>

    <div class="tbl-wrap">
        <table>
            <thead>
                <tr>
                    <th style="width:36px;">#</th>
                    <th>Nama Peralatan</th>
                    <th>Kategori</th>
                    <th style="text-align:center;">Stok</th>
                    <th>Kondisi</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peralatan as $item)
                    <tr>
                        <td style="color:var(--tx-3);font-size:12px;">
                            {{ $loop->iteration + ($peralatan->currentPage()-1) * $peralatan->perPage() }}
                        </td>
                        <td>
                            <div style="display:flex;align-items:center;gap:11px;">
                                @if($item->foto)
                                    <img src="{{ asset('storage/peralatan/'.$item->foto) }}"
                                        style="width:36px;height:36px;object-fit:cover;border-radius:6px;border:1px solid var(--border);flex-shrink:0;">
                                @else
                                    <div style="width:36px;height:36px;background:var(--bg);border-radius:6px;border:1px solid var(--border);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                        <i class="fa-solid fa-box" style="font-size:12px;color:var(--tx-3);"></i>
                                    </div>
                                @endif
                                <span style="font-weight:500;">{{ $item->nama_peralatan }}</span>
                            </div>
                        </td>
                        <td><span class="badge b-tag">{{ $item->kategori }}</span></td>
                        <td style="text-align:center;">
                            <span style="font-weight:700;color:{{ $item->jumlah_stok<=3 ? '#8b2a28' : 'var(--tx-1)' }};">
                                {{ $item->jumlah_stok }}
                            </span>
                            <span style="font-size:11.5px;color:var(--tx-3);"> unit</span>
                        </td>
                        <td>
                            @if($item->kondisi === 'Baik')
                                <span class="badge b-baik">Baik</span>
                            @elseif($item->kondisi === 'Rusak Ringan')
                                <span class="badge b-rusak-r">Rusak Ringan</span>
                            @else
                                <span class="badge b-rusak-b">Rusak Berat</span>
                            @endif
                        </td>
                        <td>
                            <div class="acts" style="justify-content:center;">
                                <a href="{{ route('peralatan.show', $item) }}" class="btn btn-sm btn-act btn-icon" title="Detail">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="{{ route('peralatan.edit', $item) }}" class="btn btn-sm btn-act-warn btn-icon" title="Edit">
                                    <i class="fa-solid fa-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('peralatan.destroy', $item) }}"
                                      onsubmit="return confirm('Hapus peralatan {{ $item->nama_peralatan }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-act-del btn-icon" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6"><div class="empty"><i class="fa-solid fa-box-open"></i><p>Tidak ada data peralatan</p></div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($peralatan->hasPages())
        <div class="pg-wrap">{{ $peralatan->links() }}</div>
    @endif
</div>
@endsection
