@extends('layouts.app')
@section('title', 'Tambah Pengguna')
@section('page-title', 'Tambah Pengguna')
@section('page-subtitle', 'Daftarkan pengguna baru')

@section('content')
<div style="max-width:480px;">
    <div class="card" style="padding:24px 26px;">

        @if($errors->any())
            <div class="err-box"><ul>
                @foreach($errors->all() as $e)
                    <li><i class="fa-solid fa-triangle-exclamation" style="font-size:11px;flex-shrink:0;"></i> {{ $e }}</li>
                @endforeach
            </ul></div>
        @endif

        <form method="POST" action="{{ route('pengguna.store') }}">
            @csrf

            <div class="fg">
                <label class="flabel">Nama Lengkap <span class="req">*</span></label>
                <input type="text" name="nama" value="{{ old('nama') }}"
                    required class="finput" placeholder="Contoh: Ahmad Fauzan">
            </div>

            <div class="fg">
                <label class="flabel">Email (Untuk Login) <span class="req">*</span></label>
                <input type="email" name="email" value="{{ old('email') }}"
                    required class="finput" placeholder="contoh@tefa.sch.id">
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                <div class="fg">
                    <label class="flabel">Kelas <span class="req">*</span></label>
                    <input type="text" name="kelas" value="{{ old('kelas') }}"
                        required class="finput" placeholder="XI PPLG 1">
                </div>
                <div class="fg">
                    <label class="flabel">Jurusan <span class="req">*</span></label>
                    <input type="text" name="jurusan" value="{{ old('jurusan') }}"
                        required class="finput" placeholder="PPLG">
                </div>
            </div>

            <div class="fg">
                <label class="flabel">No. HP <span class="opt">(opsional)</span></label>
                <input type="text" name="no_hp" value="{{ old('no_hp') }}"
                    class="finput" placeholder="08123456789">
            </div>

            <div style="display:flex;gap:8px;margin-top:4px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan
                </button>
                <a href="{{ route('pengguna.index') }}" class="btn btn-outline">
                    <i class="fa-solid fa-arrow-left"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
