@extends('layouts.app')
@section('title', 'Edit Sparepart')
@section('greeting', 'Edit Master Sparepart & Harga (HPP)')
@section('content')
    <style>
    .hg-edit-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 26px 28px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    }
    .hg-edit-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding-bottom: 16px;
        margin-bottom: 22px;
        border-bottom: 1px solid #f1f5f9;
    }
    .hg-edit-top h2 {
        margin: 0;
        font-size: 1.18rem;
        font-weight: 800;
        color: #0f172a;
    }
    .hg-edit-top p {
        margin: 4px 0 0;
        font-size: 0.84rem;
        color: #64748b;
    }
    .hg-back-btn {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #1e293b;
        font-size: 0.84rem;
        font-weight: 600;
        padding: 8px 16px;
        border-radius: 10px;
        text-decoration: none;
    }
    .hg-back-btn:hover { background: #f8fafc; }
    .hg-form-grid {
        display: grid !important;
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 18px 24px !important;
    }
    .hg-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .hg-field.full { grid-column: 1 / -1; }
    .hg-field label {
        font-size: 0.83rem;
        font-weight: 700;
        color: #1e293b;
    }
    .hg-input {
        width: 100%;
        box-sizing: border-box;
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        background: #f8fafc;
        color: #0f172a;
        font-size: 0.92rem;
        font-weight: 500;
    }
    .hg-input:focus {
        outline: none;
        background: #ffffff;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
    }
    .hg-foto-box {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 12px 14px;
        border: 1px dashed #cbd5e1;
        border-radius: 12px;
        background: #f8fafc;
    }
    .hg-foto-box img {
        width: 68px;
        height: 68px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        flex-shrink: 0;
    }
    .hg-actions-bar {
        grid-column: 1 / -1 !important;
        display: flex !important;
        flex-direction: row !important;
        justify-content: flex-end !important;
        align-items: center !important;
        gap: 12px !important;
        margin-top: 10px !important;
        padding-top: 18px !important;
        border-top: 1px solid #e2e8f0 !important;
    }
    .hg-btn-save {
        width: auto !important;
        min-width: 185px;
        height: 42px;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        background: #2563eb !important;
        color: #ffffff !important;
        border: none !important;
        padding: 0 22px !important;
        border-radius: 10px !important;
        font-weight: 700 !important;
        font-size: 0.9rem !important;
        cursor: pointer;
    }
    .hg-btn-save:hover { background: #1d4ed8 !important; }
    .hg-btn-cancel {
        width: auto !important;
        min-width: 110px;
        height: 42px;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        padding: 0 20px !important;
        border-radius: 10px !important;
        border: 1px solid #cbd5e1 !important;
        background: #ffffff !important;
        color: #334155 !important;
        font-weight: 600 !important;
        font-size: 0.9rem !important;
        text-decoration: none !important;
        box-sizing: border-box;
    }
    .hg-btn-cancel:hover { background: #f1f5f9 !important; }
    @media (max-width: 768px) {
        .hg-form-grid { grid-template-columns: 1fr !important; }
        .hg-actions-bar { flex-direction: column-reverse !important; align-items: stretch !important; }
    }
</style>

@if($errors->any())
    <div style="background:#fee2e2;border:1px solid #fca5a5;color:#991b1b;padding:12px 16px;border-radius:12px;margin-bottom:16px;font-size:0.88rem;">
        <strong>Periksa kembali inputan:</strong>
        <ul style="margin:6px 0 0 18px;">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="hg-edit-card">
    <div class="hg-edit-top">
        <div>
            <h2>Edit: {{ $sp->nama_sparepart ?? $sp->nama }}</h2>
            <p>SKU: <strong>{{ $sp->kode_sku ?? '-' }}</strong> &middot; Stok saat ini: <strong>{{ $sp->stok ?? 0 }} {{ $sp->satuan ?? 'pcs' }}</strong></p>
        </div>
        <a href="{{ url()->previous() }}" class="hg-back-btn">Kembali</a>
    </div>

    <form method="POST" action="{{ route('pembina.spareparts.update', $sp->id) }}" enctype="multipart/form-data" class="hg-form-grid">
        @csrf
        @method('PUT')

        <div class="hg-field">
            <label>Kode SKU</label>
            <input type="text" name="kode_sku" class="hg-input" value="{{ old('kode_sku', $sp->kode_sku) }}">
        </div>

        <div class="hg-field">
            <label>Nama Sparepart</label>
            <input type="text" name="nama_sparepart" class="hg-input" value="{{ old('nama_sparepart', $sp->nama_sparepart ?? $sp->nama) }}" required>
        </div>

        <div class="hg-field">
            <label>Kategori</label>
            <input type="text" name="kategori" class="hg-input" value="{{ old('kategori', $sp->kategori) }}">
        </div>

        <div class="hg-field">
            <label>Merk</label>
            <input type="text" name="merk" class="hg-input" value="{{ old('merk', $sp->merk) }}">
        </div>

        <div class="hg-field">
            <label>Tipe Kendaraan</label>
            <input type="text" name="tipe_kendaraan" class="hg-input" value="{{ old('tipe_kendaraan', $sp->tipe_kendaraan) }}">
        </div>

        <div class="hg-field">
            <label>Lokasi Rak</label>
            <input type="text" name="lokasi_rak" class="hg-input" value="{{ old('lokasi_rak', $sp->lokasi_rak) }}">
        </div>

        <div class="hg-field">
            <label>Satuan</label>
            <input type="text" name="satuan" class="hg-input" value="{{ old('satuan', $sp->satuan ?? 'pcs') }}">
        </div>

        <div class="hg-field">
            <label>Stok Saat Ini</label>
            <input type="number" name="stok" class="hg-input" value="{{ old('stok', $sp->stok ?? 0) }}">
        </div>

        <div class="hg-field">
            <label>Stok Minimum</label>
            <input type="number" name="stok_minimum" class="hg-input" value="{{ old('stok_minimum', $sp->stok_minimum ?? 0) }}">
        </div>

        <div class="hg-field">
            <label>Harga Jual (Rp)</label>
            <input type="number" name="harga_jual" class="hg-input" value="{{ old('harga_jual', $sp->harga_jual ?? 0) }}" required>
        </div>

        @if(auth()->user()->role === 'pembina')
        <div class="hg-field">
            <label>Harga Modal / HPP (Rp)</label>
            <input type="number" name="harga_modal" class="hg-input" value="{{ old('harga_modal', $sp->harga_modal ?? 0) }}">
        </div>
        @endif

        <div class="hg-field full">
            <label>Ganti Foto Sparepart</label>
            <div class="hg-foto-box">
                @php
                    $fotoPath = $sp->foto ?? $sp->gambar ?? null;
                @endphp
                @if($fotoPath)
                    <img src="{{ str_starts_with($fotoPath, 'http') ? $fotoPath : asset('storage/' . ltrim($fotoPath, '/')) }}" onerror="this.src='{{ asset(ltrim($fotoPath, '/')) }}'" alt="Foto Sparepart">
                @endif
                <div style="flex:1;">
                    <input type="file" name="foto" accept="image/*" class="hg-input">
                    <small style="color:#64748b;display:block;margin-top:4px;">Format JPG, PNG, atau WEBP. Kosongkan jika tidak ingin mengganti foto.</small>
                </div>
            </div>
        </div>

        <div class="hg-actions-bar">
            <a href="{{ url()->previous() }}" class="hg-btn-cancel">Batal</a>
            <button type="submit" class="hg-btn-save">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
