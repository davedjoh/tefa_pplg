@extends('layouts.app')
@section('title', 'Edit Peralatan')
@section('page-title', 'Edit Peralatan')
@section('page-subtitle', $peralatan->nama_peralatan)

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

        <form method="POST" action="{{ route('peralatan.update', $peralatan) }}" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="fg">
                <label class="flabel">Nama Peralatan <span class="req">*</span></label>
                <input type="text" name="nama_peralatan"
                    value="{{ old('nama_peralatan', $peralatan->nama_peralatan) }}"
                    required class="finput">
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                <div class="fg">
                    <label class="flabel">Kategori <span class="req">*</span></label>
                    <input type="text" name="kategori"
                        value="{{ old('kategori', $peralatan->kategori) }}"
                        required class="finput">
                </div>
                <div class="fg">
                    <label class="flabel">Jumlah Stok <span class="req">*</span></label>
                    <input type="number" name="jumlah_stok"
                        value="{{ old('jumlah_stok', $peralatan->jumlah_stok) }}"
                        required min="0" class="finput">
                </div>
            </div>

            <div class="fg">
                <label class="flabel">Kondisi <span class="req">*</span></label>
                <select name="kondisi" required class="finput" style="max-width:200px;">
                    @foreach(['Baik','Rusak Ringan','Rusak Berat'] as $k)
                        <option value="{{ $k }}" {{ old('kondisi',$peralatan->kondisi)==$k ? 'selected':'' }}>{{ $k }}</option>
                    @endforeach
                </select>
            </div>

            <div class="fg">
                <label class="flabel">Foto <span class="opt">(opsional)</span></label>
                @if($peralatan->foto)
                    <div style="margin-bottom:8px;">
                        <img src="{{ asset('storage/peralatan/'.$peralatan->foto) }}"
                            style="width:80px;height:80px;object-fit:cover;border-radius:8px;border:1px solid var(--border);">
                        <p class="fhint" style="margin-top:4px;">Upload baru untuk mengganti</p>
                    </div>
                @endif
                <input type="file" name="foto" accept="image/*" class="finput"
                    onchange="previewFoto(this)">
                <img id="fotoPreview" src="" alt=""
                    style="display:none;margin-top:10px;width:80px;height:80px;object-fit:cover;border-radius:8px;border:1px solid var(--border);">
            </div>

            <div style="display:flex;gap:8px;margin-top:4px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan
                </button>
                <a href="{{ route('peralatan.index') }}" class="btn btn-outline">
                    <i class="fa-solid fa-arrow-left"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function previewFoto(input) {
    const pr = document.getElementById('fotoPreview');
    if (input.files && input.files[0]) {
        const r = new FileReader();
        r.onload = e => { pr.src = e.target.result; pr.style.display = 'block'; };
        r.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
