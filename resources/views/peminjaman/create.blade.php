@extends('layouts.app')
@section('title', 'Tambah Peminjaman')
@section('page-title', 'Tambah Peminjaman')
@section('page-subtitle', 'Catat data peminjaman baru')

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

        <form method="POST" action="{{ route('peminjaman.store') }}">
            @csrf

            @if(Auth::user()->isAdmin())
                <div class="fg">
                    <label class="flabel">Peminjam <span class="req">*</span></label>
                    <select name="pengguna_id" required class="finput">
                        <option value="">— Pilih Pengguna —</option>
                        @foreach($pengguna as $p)
                            <option value="{{ $p->id }}" {{ old('pengguna_id')==$p->id ? 'selected':'' }}>
                                {{ $p->nama }} ({{ $p->kelas }})
                            </option>
                        @endforeach
                    </select>
                </div>
            @else
                <div class="fg">
                    <label class="flabel">Peminjam <span class="req">*</span></label>
                    <input type="text" class="finput" value="{{ Auth::user()->pengguna?->nama ?? 'Data Tidak Ditemukan' }} ({{ Auth::user()->pengguna?->kelas ?? '-' }})" disabled style="background-color: var(--bg-1);">
                    <input type="hidden" name="pengguna_id" value="{{ Auth::user()->pengguna?->id }}">
                </div>
            @endif

            <div class="fg">
                <label class="flabel">Peralatan <span class="req">*</span></label>
                <select name="peralatan_id" required class="finput" id="pSelect" onchange="updateStok(this)">
                    <option value="">— Pilih Peralatan —</option>
                    @foreach($peralatan as $p)
                        <option value="{{ $p->id }}" data-stok="{{ $p->jumlah_stok }}"
                            {{ old('peralatan_id')==$p->id ? 'selected':'' }}>
                            {{ $p->nama_peralatan }} (Stok: {{ $p->jumlah_stok }})
                        </option>
                    @endforeach
                </select>
                <p class="fhint" id="stokInfo" style="display:none;">
                    Stok tersedia: <strong id="stokNum" style="color:var(--coral-dk);"></strong> unit
                </p>
            </div>

            <div class="fg">
                <label class="flabel">Jumlah Pinjam <span class="req">*</span></label>
                <input type="number" name="jumlah_pinjam" id="jumlahInput"
                    value="{{ old('jumlah_pinjam', 1) }}"
                    required min="1" class="finput" style="max-width:160px;">
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                <div class="fg">
                    <label class="flabel">Tgl Pinjam <span class="req">*</span></label>
                    <input type="date" name="tanggal_pinjam"
                        value="{{ old('tanggal_pinjam', date('Y-m-d')) }}"
                        required class="finput">
                </div>
                <div class="fg">
                    <label class="flabel">Tgl Kembali <span class="req">*</span></label>
                    <input type="date" name="tanggal_kembali"
                        value="{{ old('tanggal_kembali') }}"
                        required class="finput">
                </div>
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

<script>
function updateStok(sel) {
    const opt = sel.options[sel.selectedIndex];
    const stok = opt.dataset.stok;
    const info = document.getElementById('stokInfo');
    const num  = document.getElementById('stokNum');
    const inp  = document.getElementById('jumlahInput');
    if (stok !== undefined && sel.value) {
        num.textContent = stok;
        inp.max = stok;
        info.style.display = 'block';
    } else {
        info.style.display = 'none';
    }
}
</script>
@endsection
