@extends('layouts.app')
@section('title', 'Edit Peminjaman')
@section('page-title', 'Edit Peminjaman')
@section('page-subtitle', 'Ubah data peminjaman #{{ $peminjaman->id }}')

@section('content')
<div style="max-width:520px;">
    <div class="card" style="padding:24px 26px;">

        @if($errors->any())
            <div class="err-box"><ul>
                @foreach($errors->all() as $e)
                    <li><i class="fa-solid fa-triangle-exclamation" style="font-size:11px;flex-shrink:0;"></i> {{ $e }}</li>
                @endforeach
            </ul></div>
        @endif

        <form method="POST" action="{{ route('peminjaman.update', $peminjaman) }}">
            @csrf @method('PUT')

            <div class="fg">
                <label class="flabel">Peminjam <span class="req">*</span></label>
                <select name="pengguna_id" required class="finput">
                    @foreach($pengguna as $p)
                        <option value="{{ $p->id }}"
                            {{ old('pengguna_id', $peminjaman->pengguna_id)==$p->id ? 'selected':'' }}>
                            {{ $p->nama }} ({{ $p->kelas }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="fg">
                <label class="flabel">Peralatan <span class="req">*</span></label>
                <select name="peralatan_id" required class="finput">
                    @foreach($peralatan as $p)
                        <option value="{{ $p->id }}"
                            {{ old('peralatan_id', $peminjaman->peralatan_id)==$p->id ? 'selected':'' }}>
                            {{ $p->nama_peralatan }} (Stok: {{ $p->jumlah_stok }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="fg">
                <label class="flabel">Jumlah Pinjam <span class="req">*</span></label>
                <input type="number" name="jumlah_pinjam"
                    value="{{ old('jumlah_pinjam', $peminjaman->jumlah_pinjam) }}"
                    required min="1" class="finput" style="max-width:160px;">
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                <div class="fg">
                    <label class="flabel">Tgl Pinjam <span class="req">*</span></label>
                    <input type="date" name="tanggal_pinjam"
                        value="{{ old('tanggal_pinjam', $peminjaman->tanggal_pinjam->format('Y-m-d')) }}"
                        required class="finput">
                </div>
                <div class="fg">
                    <label class="flabel">Tgl Kembali <span class="req">*</span></label>
                    <input type="date" name="tanggal_kembali"
                        value="{{ old('tanggal_kembali', $peminjaman->tanggal_kembali->format('Y-m-d')) }}"
                        required class="finput">
                </div>
            </div>

            <div class="fg">
                <label class="flabel">Status <span class="req">*</span></label>
                <select name="status" required class="finput" style="max-width:200px;">
                    <option value="Dipinjam"     {{ old('status',$peminjaman->status)=='Dipinjam'     ? 'selected':'' }}>Dipinjam</option>
                    <option value="Dikembalikan" {{ old('status',$peminjaman->status)=='Dikembalikan' ? 'selected':'' }}>Dikembalikan</option>
                </select>
            </div>

            <div style="display:flex;gap:8px;margin-top:4px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan
                </button>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-outline">
                    <i class="fa-solid fa-arrow-left"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
