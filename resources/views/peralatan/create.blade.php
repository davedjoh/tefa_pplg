@extends('layouts.app')
@section('title', 'Tambah Peralatan')
@section('page-title', 'Tambah Peralatan')
@section('page-subtitle', 'Tambah data peralatan ke inventaris')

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

        <form method="POST" action="{{ route('peralatan.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="fg">
                <label class="flabel">Nama Peralatan <span class="req">*</span></label>
                <input type="text" name="nama_peralatan" value="{{ old('nama_peralatan') }}"
                    required class="finput" placeholder="Contoh: Laptop Asus">
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                <div class="fg">
                    <label class="flabel">Kategori <span class="req">*</span></label>
                    <input type="text" name="kategori" value="{{ old('kategori') }}"
                        required class="finput" placeholder="Laptop">
                </div>
                <div class="fg">
                    <label class="flabel">Jumlah Stok <span class="req">*</span></label>
                    <input type="number" name="jumlah_stok" value="{{ old('jumlah_stok', 0) }}"
                        required min="0" class="finput">
                </div>
            </div>

            <div class="fg">
                <label class="flabel">Kondisi <span class="req">*</span></label>
                <select name="kondisi" required class="finput" style="max-width:200px;">
                    <option value="Baik"        {{ old('kondisi')=='Baik'        ? 'selected':'' }}>Baik</option>
                    <option value="Rusak Ringan" {{ old('kondisi')=='Rusak Ringan' ? 'selected':'' }}>Rusak Ringan</option>
                    <option value="Rusak Berat"  {{ old('kondisi')=='Rusak Berat'  ? 'selected':'' }}>Rusak Berat</option>
                </select>
            </div>

            <div class="fg">
                <label class="flabel">Foto <span class="opt">(opsional)</span></label>
                <input type="file" name="foto" accept="image/*" class="finput"
                    id="fotoInput" onchange="previewFoto(this)">
                <p class="fhint">JPG, PNG, GIF — maks. 2MB</p>
                <img id="fotoPreview" src="" alt=""
                    style="display:none;margin-top:10px;width:88px;height:88px;object-fit:cover;border-radius:8px;border:1px solid var(--border);">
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
