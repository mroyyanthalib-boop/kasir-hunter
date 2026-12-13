@extends('layouts.app')
@section('title', 'Detail Sparepart')
@section('greeting', 'Detail Sparepart & Riwayat Stok')
@section('content')
    <div class="soft-card">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:14px;">
            <div>
                <h2 style="margin:0;font-size:18px;">{{ $sp->nama_sparepart }}</h2>
                <div style="font-size:12px;color:#64748b;">SKU: <strong>{{ $sp->kode_sku }}</strong> · Rak: {{ $sp->lokasi_rak ?? '-' }}</div>
            </div>
            <a href="{{ route('pembina.spareparts.index') }}" class="btn btn-soft">Kembali</a>
        </div>

        <div style="display:grid;grid-template-columns:250px 1fr;gap:18px;align-items:start;">
            <div style="background:#f8fbff;border:1px solid #dbeafe;border-radius:14px;padding:12px;text-align:center;">
                @if(!empty($sp->foto))
                    <img src="{{ asset('images/sparepart/' . $sp->foto) }}" alt="{{ $sp->nama_sparepart }}" style="width:100%;max-height:230px;object-fit:cover;border-radius:10px;">
                @else
                    <div style="padding:54px 10px;color:#64748b;font-size:12px;">Belum ada foto sparepart</div>
                @endif
            </div>

            <div class="table-wrap" style="margin:0;">
                <table>
                    <tbody>
                        <tr><th style="width:170px;">Kode SKU</th><td>{{ $sp->kode_sku }}</td></tr>
                        <tr><th>Kategori / Merk</th><td>{{ $sp->kategori ?? '-' }} / {{ $sp->merk ?? '-' }}</td></tr>
                        <tr><th>Tipe Kendaraan</th><td>{{ $sp->tipe_kendaraan ?? '-' }}</td></tr>
                        <tr><th>Lokasi Rak</th><td>{{ $sp->lokasi_rak ?? '-' }}</td></tr>
                        <tr><th>Stok / Minimum</th><td><span class="badge">{{ $sp->stok }} {{ $sp->satuan }}</span> (Min: {{ $sp->stok_minimum }})</td></tr>
                        @if(auth()->user()->role === 'pembina')
<tr><th>Harga Modal (HPP)</th><td>Rp {{ number_format($sp->harga_modal, 0, ',', '.') }}</td></tr>
@endif
                        <tr><th>Harga Jual</th><td style="font-weight:700;">Rp {{ number_format($sp->harga_jual, 0, ',', '.') }}</td></tr>
                        @if(auth()->user()->role === 'pembina')
<tr><th>Margin / Unit</th><td style="font-weight:700;color:#1d4ed8;">Rp {{ number_format($sp->harga_jual - $sp->harga_modal, 0, ',', '.') }}</td></tr>
@endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="soft-card">
        <h3 style="margin:0 0 8px;font-size:15px;">Mutasi Stok Sparepart Ini</h3>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Waktu</th><th>Jenis</th><th>Perubahan</th><th>Sebelum → Sesudah</th><th>Petugas</th><th>Catatan</th></tr></thead>
                <tbody>
                    @forelse($movements as $m)
                        <tr>
                            <td>{{ $m->created_at }}</td>
                            <td><span class="badge">{{ strtoupper($m->jenis) }}</span></td>
                            <td><strong>{{ $m->qty_perubahan > 0 ? "+{$m->qty_perubahan}" : $m->qty_perubahan }}</strong></td>
                            <td>{{ $m->stok_sebelum }} → <strong>{{ $m->stok_sesudah }}</strong></td>
                            <td>{{ $m->petugas ?? '-' }}</td>
                            <td>{{ $m->catatan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="color:#64748b;">Belum ada riwayat mutasi untuk sparepart ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>




@endsection
