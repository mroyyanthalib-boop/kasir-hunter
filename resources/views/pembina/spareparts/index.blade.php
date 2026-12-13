@extends('layouts.app')

@section('title', 'Master Sparepart & HPP - Hunter Garage')

@section('content')

{{-- HG_SP_ALERT_BANNER --}}
@if(session('success'))
  <div style="background:#ecfdf5;border:1px solid #6ee7b7;color:#065f46;padding:13px 18px;border-radius:14px;font-size:13.5px;font-weight:700;margin-bottom:16px;">
    {{ session('success') }}
  </div>
@endif
@if(session('error') || $errors->any())
  <div style="background:#fef2f2;border:1px solid #fca5a5;color:#991b1b;padding:13px 18px;border-radius:14px;font-size:13.5px;font-weight:700;margin-bottom:16px;">
    {{ session('error') ?? $errors->first() }}
  </div>
@endif
@php
  $items = $spareparts ?? ($items ?? collect());
@endphp

<div class="hg-cat-wrap">
  <div class="hg-cat-top">
    <div>
      <h2 style="margin:0;border:0;padding:0;">Master Sparepart &amp; HPP</h2>
      <div class="hg-cat-desc">Katalog pendataan sparepart internal untuk Admin &amp; Pembina Hunter Garage.</div>
    </div>
    <div id="hg-sp-flash-alert">
@if(session('success'))
    <div style="background:#dcfce7;border:1px solid #86efac;color:#166534;padding:12px 16px;border-radius:12px;margin-bottom:14px;font-size:0.86rem;font-weight:600;">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div style="background:#fee2e2;border:1px solid #fca5a5;color:#991b1b;padding:12px 16px;border-radius:12px;margin-bottom:14px;font-size:0.86rem;font-weight:600;">{{ session('error') }}</div>
@endif
@if($errors->any())
    <div style="background:#fee2e2;border:1px solid #fca5a5;color:#991b1b;padding:12px 16px;border-radius:12px;margin-bottom:14px;font-size:0.86rem;">
        <strong>Data belum tersimpan karena:</strong>
        <ul style="margin:4px 0 0 18px;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif
</div>
<div class="hg-cat-toolbar">
      <input type="text" id="hgSparepartSearch" placeholder="Cari SKU, nama, merk, atau rak..." class="hg-search-input">
      <a href="{{ \Illuminate\Support\Facades\Route::has('pembina.spareparts.create') ? route('pembina.spareparts.create') : url((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'spareparts/create') }}" class="hg-btn-input-data">+ Input Data</a>
    </div>
  </div>

  <div class="hg-card-grid" id="hgSparepartGrid">
    @forelse($items as $sp)
      @php
        $hpp = (float) ($sp->harga_modal ?? 0);
        $jual = (float) ($sp->harga_jual ?? 0);
        $margin = $jual - $hpp;
        $stok = (int) ($sp->stok ?? $sp->stok_awal ?? 0);
        $minStok = (int) ($sp->stok_minimum ?? 5);
        $fotoPath = !empty($sp->foto) ? (str_starts_with($sp->foto, 'http') ? $sp->foto : asset('images/sparepart/' . basename($sp->foto))) : null;
        $searchBlob = strtolower(($sp->kode_sku ?? '') . ' ' . ($sp->nama_sparepart ?? '') . ' ' . ($sp->merk ?? '') . ' ' . ($sp->kategori ?? '') . ' ' . ($sp->tipe_kendaraan ?? '') . ' ' . ($sp->lokasi_rak ?? ''));
      @endphp
      <article class="hg-sp-card" data-search="{{ $searchBlob }}">
        <div class="hg-sp-media">
          @if($fotoPath)
            <img src="{{ $fotoPath }}" alt="{{ $sp->nama_sparepart ?? 'Sparepart' }}" loading="lazy">
          @else
            <div class="hg-sp-noimg">No Foto</div>
          @endif
          <span class="hg-sp-chip">{{ $sp->kode_sku ?? '-' }}</span>
        </div>

        <div class="hg-sp-body">
          <div class="hg-sp-title-row">
            <h3 class="hg-sp-name">{{ $sp->nama_sparepart ?? 'Sparepart' }}</h3>
            <span class="hg-sp-price">Rp {{ number_format($jual, 0, ',', '.') }}</span>
          </div>

          <div class="hg-sp-meta-text">
            {{ $sp->merk ?? 'Umum' }} &bull; {{ $sp->tipe_kendaraan ?? 'All Unit' }}
          </div>

          <div class="hg-sp-specs">
            <div><span>HPP:</span> <strong>Rp {{ number_format($hpp, 0, ',', '.') }}</strong></div>
            <div><span>Margin:</span> <strong>Rp {{ number_format($margin, 0, ',', '.') }}</strong></div>
            <div><span>Rak:</span> <strong>{{ $sp->lokasi_rak ?? '-' }}</strong></div>
            <div><span>Stok / Min:</span> <strong>{{ $stok }} / {{ $minStok }}</strong></div>
          </div>

          <div class="hg-sp-foot-actions">
            @if(\Illuminate\Support\Facades\Route::has('pembina.spareparts.show'))
              <a href="{{ route('pembina.spareparts.show', $sp->id) }}" class="hg-act-btn">Detail</a>
            @endif
            @if(\Illuminate\Support\Facades\Route::has('pembina.spareparts.edit'))
              <a href="{{ route('pembina.spareparts.edit', $sp->id) }}" class="hg-act-btn">Edit</a>
            @endif
            @if(\Illuminate\Support\Facades\Route::has('pembina.spareparts.destroy'))
              <form method="POST" action="{{ route('pembina.spareparts.destroy', $sp->
<div class="mb-3">
  <label class="form-label" for="hgSpStok">Stok Awal</label>
  <input type="number" id="hgSpStok" name="stok" value="{{ old('stok', 0) }}" min="0" step="1" class="form-control" required>
</div>id) }}" onsubmit="return confirm('Hapus sparepart ini?')" style="display:inline;margin:0;">
                @csrf
<input type="hidden" name="harga_modal" value="0">
                @method('DELETE')
                <button type="submit" class="hg-act-btn hg-act-danger">Hapus</button>
              </form>
            @endif
          </div>
        </div>
      </article>
    @empty
      <div class="hg-empty-box">Belum ada data master sparepart. Klik <strong>Input Data</strong> untuk menambahkan barang.</div>
    @endforelse
  </div>
</div>

<style>
  .hg-cat-wrap { display: flex; flex-direction: column; gap: 20px; }
  .hg-cat-top { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px; padding-bottom: 14px; border-bottom: 1px solid rgba(37,99,235,0.15); }
  .hg-cat-desc { font-size: 13px; color: #475569; margin-top: 3px; }
  .hg-cat-toolbar { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
  .hg-search-input { width: 250px !important; padding: 9px 13px !important; border-radius: 10px !important; border: 1px solid rgba(37,99,235,0.28) !important; background: #fff !important; font-size: 13px !important; }
  .hg-btn-input-data { display: inline-flex; align-items: center; justify-content: center; padding: 10px 18px; border-radius: 11px; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: #ffffff !important; font-weight: 700; font-size: 13px; text-decoration: none; box-shadow: 0 8px 18px rgba(37,99,235,0.26); transition: transform 0.16s ease, box-shadow 0.16s ease; }
  .hg-btn-input-data:hover { transform: translateY(-1px); box-shadow: 0 12px 22px rgba(37,99,235,0.32); }

  .hg-card-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
  .hg-sp-card { background: #ffffff; border: 1px solid rgba(37,99,235,0.16); border-radius: 18px; overflow: hidden; box-shadow: 0 10px 24px rgba(30,58,138,0.07); display: flex; flex-direction: column; transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.2s ease, border-color 0.2s ease; }
  .hg-sp-card:hover { transform: translateY(-4px); border-color: rgba(37,99,235,0.38); box-shadow: 0 16px 32px rgba(37,99,235,0.14); }

  .hg-sp-media { position: relative; height: 175px; background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); display: flex; align-items: center; justify-content: center; overflow: hidden; }
  .hg-sp-media img { width: 100%; height: 100%; object-fit: cover; display: block; }
  .hg-sp-noimg { font-size: 13px; font-weight: 700; color: #1d4ed8; background: rgba(255,255,255,0.85); padding: 6px 12px; border-radius: 999px; }
  .hg-sp-chip { position: absolute; top: 10px; left: 10px; background: rgba(255,255,255,0.92); color: #1e3a8a; border: 1px solid rgba(37,99,235,0.22); padding: 4px 10px; border-radius: 999px; font-size: 11px; font-weight: 800; }

  .hg-sp-body { padding: 16px; display: flex; flex-direction: column; gap: 10px; flex: 1; }
  .hg-sp-title-row { display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; }
  .hg-sp-name { margin: 0 !important; font-size: 15.5px !important; font-weight: 800 !important; color: #0f172a !important; line-height: 1.3; }
  .hg-sp-price { font-size: 14.5px; font-weight: 800; color: #1d4ed8; white-space: nowrap; }
  .hg-sp-meta-text { font-size: 12.5px; color: #475569; font-weight: 500; }

  .hg-sp-specs { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 6px 10px; padding: 10px 12px; border-radius: 12px; background: #eff6ff; border: 1px solid rgba(37,99,235,0.14); font-size: 12px; color: #1e3a8a; }
  .hg-sp-specs strong { color: #0f172a; }

  .hg-sp-foot-actions { margin-top: auto; padding-top: 8px; display: flex; flex-wrap: wrap; gap: 8px; }
  .hg-act-btn { display: inline-flex; align-items: center; justify-content: center; padding: 7px 12px !important; border-radius: 9px !important; background: #eff6ff !important; color: #1d4ed8 !important; border: 1px solid rgba(37,99,235,0.25) !important; font-size: 12px !important; font-weight: 700 !important; text-decoration: none; cursor: pointer; box-shadow: none !important; min-width: 0 !important; width: auto !important; }
  .hg-act-btn:hover { background: #2563eb !important; color: #ffffff !important; }
  .hg-act-danger { background: #ffe4e6 !important; color: #be123c !important; border-color: rgba(190,18,60,0.25) !important; }
  .hg-act-danger:hover { background: #e11d48 !important; color: #ffffff !important; }

  .hg-empty-box { grid-column: 1 / -1; text-align: center; padding: 32px 18px; border-radius: 16px; background: #eff6ff; color: #1e3a8a; font-size: 13.5px; }

  @media (max-width: 1050px) { .hg-card-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
  @media (max-width: 680px) { .hg-card-grid { grid-template-columns: 1fr; } .hg-search-input { width: 100% !important; } }
</style>

<script>
  (function () {
    const inp = document.getElementById('hgSparepartSearch');
    const cards = Array.from(document.querySelectorAll('#hgSparepartGrid .hg-sp-card'));
    if (!inp || !cards.length) return;
    inp.addEventListener('input', function () {
      const q = this.value.trim().toLowerCase();
      cards.forEach(card => {
        const hay = card.getAttribute('data-search') || '';
        card.style.display = (!q || hay.includes(q)) ? '' : 'none';
      });
    });
  })();
</script>







{{-- HG_SPAREPART_FULL_CRUD_UI --}}
@php
    $spItemsJson = \Illuminate\Support\Facades\Schema::hasTable('spareparts')
        ? \Illuminate\Support\Facades\DB::table('spareparts')->get()->keyBy('id')
        : collect();
@endphp

<div id="hgSpModalBackdrop" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,0.52);backdrop-filter:blur(3px);z-index:99999;align-items:center;justify-content:center;padding:18px;">
  <div style="background:#ffffff;border:1px solid rgba(37,99,235,0.2);border-radius:20px;max-width:560px;width:100%;max-height:90vh;overflow-y:auto;padding:24px 26px;box-shadow:0 24px 48px rgba(15,23,42,0.22);">
    <div style="display:flex;align-items:center;justify-content:space-between;padding-bottom:14px;margin-bottom:18px;border-bottom:1px solid rgba(37,99,235,0.14);">
      <div>
        <h3 id="hgSpModalTitle" style="margin:0 0 3px 0;font-size:18px;font-weight:800;color:#0f172a;">Tambah Sparepart Baru</h3>
        <p id="hgSpModalSub" style="margin:0;font-size:12.5px;color:#475569;">Lengkapi data SKU, nama barang, HPP, harga jual, dan stok minimal.</p>
      </div>
      <button type="button" id="hgSpModalClose" style="width:34px;height:34px;border-radius:10px;border:1px solid #cbd5e1;background:#f8fafc;color:#334155;font-weight:800;cursor:pointer;">✕</button>
    </div>

    {{-- MODE DETAIL --}}
    <div id="hgSpDetailBody" style="display:none;font-size:13.5px;color:#0f172a;line-height:1.6;"></div>

    {{-- MODE FORM INPUT & EDIT --}}
    <form id="hgSpCrudForm" method="POST" enctype="multipart/form-data" style="display:flex;flex-direction:column;gap:13px;">
      @csrf
<input type="hidden" name="harga_modal" value="0">
      <input type="hidden" name="_method" id="hgSpMethod" value="POST" disabled>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div>
          <label style="display:block;font-size:12px;font-weight:700;color:#1e3a8a;margin-bottom:5px;">Kode SKU *</label>
          <input type="text" name="kode" id="f_kode" required placeholder="SP-KMP-003" style="width:100%;height:39px;padding:7px 12px;border-radius:10px;border:1px solid #bfdbfe;box-sizing:border-box;">
        </div>
        <div>
          <label style="display:block;font-size:12px;font-weight:700;color:#1e3a8a;margin-bottom:5px;">Lokasi Rak</label>
          <input type="text" name="rak" id="f_rak" placeholder="RAK-A1" style="width:100%;height:39px;padding:7px 12px;border-radius:10px;border:1px solid #bfdbfe;box-sizing:border-box;">
        </div>
      </div>

      <div>
        <label style="display:block;font-size:12px;font-weight:700;color:#1e3a8a;margin-bottom:5px;">Nama Sparepart *</label>
        <input type="text" name="nama" id="f_nama" required placeholder="Kampas Rem Depan Vario" style="width:100%;height:39px;padding:7px 12px;border-radius:10px;border:1px solid #bfdbfe;box-sizing:border-box;">
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div>
          <label style="display:block;font-size:12px;font-weight:700;color:#1e3a8a;margin-bottom:5px;">Merk</label>
          <input type="text" name="merk" id="f_merk" placeholder="Nissin / AHM" style="width:100%;height:39px;padding:7px 12px;border-radius:10px;border:1px solid #bfdbfe;box-sizing:border-box;">
        </div>
        <div>
          <label style="display:block;font-size:12px;font-weight:700;color:#1e3a8a;margin-bottom:5px;">Tipe Kendaraan</label>
          <input type="text" name="tipe_kendaraan" id="f_tipe" placeholder="Vario 125 / 150" style="width:100%;height:39px;padding:7px 12px;border-radius:10px;border:1px solid #bfdbfe;box-sizing:border-box;">
        </div>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div>
          <label style="display:block;font-size:12px;font-weight:700;color:#1e3a8a;margin-bottom:5px;">Harga Modal / HPP (Rp) *</label>
          <input type="number" name="hpp" id="f_hpp" required min="0" value="0" style="width:100%;height:39px;padding:7px 12px;border-radius:10px;border:1px solid #bfdbfe;box-sizing:border-box;">
        </div>
        <div>
          <label style="display:block;font-size:12px;font-weight:700;color:#1e3a8a;margin-bottom:5px;">Harga Jual (Rp) *</label>
          <input type="number" name="harga_jual" id="f_harga" required min="0" value="0" style="width:100%;height:39px;padding:7px 12px;border-radius:10px;border:1px solid #bfdbfe;box-sizing:border-box;">
        </div>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div>
          <label style="display:block;font-size:12px;font-weight:700;color:#1e3a8a;margin-bottom:5px;">Stok Saat Ini *</label>
          <input type="number" name="stok" id="f_stok" required min="0" value="0" style="width:100%;height:39px;padding:7px 12px;border-radius:10px;border:1px solid #bfdbfe;box-sizing:border-box;">
        </div>
        <div>
          <label style="display:block;font-size:12px;font-weight:700;color:#1e3a8a;margin-bottom:5px;">Stok Minimal *</label>
          <input type="number" name="stok_minimal" id="f_min" required min="0" value="5" style="width:100%;height:39px;padding:7px 12px;border-radius:10px;border:1px solid #bfdbfe;box-sizing:border-box;">
        </div>
      </div>

      <div>
        <label style="display:block;font-size:12px;font-weight:700;color:#1e3a8a;margin-bottom:5px;">Foto Sparepart (Opsional)</label>
        <input type="file" name="foto" accept="image/*" style="width:100%;padding:7px;border-radius:10px;border:1px solid #bfdbfe;box-sizing:border-box;font-size:12.5px;">
      </div>

      <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:8px;">
        <button type="button" id="hgSpBtnBatal" style="height:40px;padding:0 18px;border-radius:11px;border:1px solid #cbd5e1;background:#ffffff;color:#334155;font-weight:700;cursor:pointer;">Batal</button>
        <button type="submit" style="height:40px;padding:0 22px;border-radius:11px;border:0;background:linear-gradient(135deg,#3b82f6,#2563eb);color:#ffffff;font-weight:800;cursor:pointer;">Simpan Data</button>
      </div>
    </form>

    <form id="hgSpDeleteForm" method="POST" style="display:none;">
      @csrf
<input type="hidden" name="harga_modal" value="0">
    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const spMap = @json($spItemsJson);
  const spList = Object.values(spMap || {});
  const isAdmin = window.location.pathname.startsWith('/admin');
  const baseUrl = isAdmin ? '/admin/spareparts-audit-save' : '/pembina/spareparts-audit-save';

  const backdrop = document.getElementById('hgSpModalBackdrop');
  const modalTitle = document.getElementById('hgSpModalTitle');
  const modalSub = document.getElementById('hgSpModalSub');
  const detailBody = document.getElementById('hgSpDetailBody');
  const crudForm = document.getElementById('hgSpCrudForm');
  const methodInp = document.getElementById('hgSpMethod');
  const deleteForm = document.getElementById('hgSpDeleteForm');

  const closeModal = () => { backdrop.style.display = 'none'; };
  crudForm.addEventListener('submit', function () {
    const syncAlias = (srcId, aliasNames) => {
      const el = document.getElementById(srcId);
      if (!el) return;
      aliasNames.forEach(name => {
        if (el.name === name) return;
        let h = crudForm.querySelector('input[type="hidden"][name="' + name + '"]');
        if (!h) {
          h = document.createElement('input');
          h.type = 'hidden';
          h.name = name;
          crudForm.appendChild(h);
        }
        h.value = el.value;
      });
    };
    syncAlias('f_kode', ['kode', 'kode_sparepart', 'sku']);
    syncAlias('f_nama', ['nama', 'nama_sparepart']);
    syncAlias('f_merk', ['merk', 'merek']);
    syncAlias('f_tipe', ['tipe_kendaraan', 'kendaraan', 'jenis_kendaraan']);
    syncAlias('f_hpp', ['hpp', 'harga_beli', 'harga_modal']);
    syncAlias('f_harga', ['harga_jual', 'harga']);
    syncAlias('f_stok', ['stok', 'jumlah_stok']);
    syncAlias('f_min', ['stok_minimal', 'min_stok', 'minimum_stok']);
    syncAlias('f_rak', ['rak', 'lokasi_rak']);
  });
  document.getElementById('hgSpModalClose').addEventListener('click', closeModal);
  document.getElementById('hgSpBtnBatal').addEventListener('click', closeModal);
  backdrop.addEventListener('click', (e) => { if (e.target === backdrop) closeModal(); });

  function findItemFromCard(btn) {
    const card = btn.closest('div[style*="border-radius"], .card, article') || btn.parentElement.parentElement;
    const txt = (card ? card.textContent : '') || '';
    return spList.find(it => (it.kode && txt.includes(it.kode)) || (it.nama && txt.includes(it.nama))) || null;
  }

  // 1. Tombol "+ Input Data"
  document.querySelectorAll('button, a').forEach(el => {
    const label = (el.textContent || '').trim();
    if (/^\+\s*Input\s*Data$/i.test(label)) {
      el.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        modalTitle.textContent = 'Tambah Sparepart Baru';
        modalSub.textContent = 'Input data produk sparepart dan HPP baru ke sistem Hunter Garage.';
        detailBody.style.display = 'none';
        crudForm.style.display = 'flex';
        crudForm.action = baseUrl;
        methodInp.disabled = true;
        crudForm.reset();
        document.getElementById('f_min').value = 5;
        backdrop.style.display = 'flex';
      }, true);
    }

    // 2. Tombol "Detail"
    if (/^Detail$/i.test(label)) {
      el.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        const item = findItemFromCard(el);
        if (!item) return;
        const hpp = Number(item.hpp ?? item.harga_beli ?? 0);
        const jual = Number(item.harga_jual ?? item.harga ?? 0);
        const margin = jual - hpp;
        modalTitle.textContent = item.nama || 'Detail Sparepart';
        modalSub.textContent = 'SKU: ' + (item.kode || '-');
        crudForm.style.display = 'none';
        detailBody.style.display = 'block';
        detailBody.innerHTML = `
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;background:#f8fbff;padding:16px;border-radius:14px;border:1px solid #dbeafe;">
            <div><span style="color:#64748b;font-size:12px;">Kode SKU</span><div style="font-weight:800;">${item.kode || '-'}</div></div>
            <div><span style="color:#64748b;font-size:12px;">Lokasi Rak</span><div style="font-weight:800;">${item.rak || '-'}</div></div>
            <div><span style="color:#64748b;font-size:12px;">Merk</span><div style="font-weight:700;">${item.merk || '-'}</div></div>
            <div><span style="color:#64748b;font-size:12px;">Tipe Kendaraan</span><div style="font-weight:700;">${item.tipe_kendaraan || item.kendaraan || '-'}</div></div>
            <div><span style="color:#64748b;font-size:12px;">Harga Modal (HPP)</span><div style="font-weight:800;">Rp ${hpp.toLocaleString('id-ID')}</div></div>
            <div><span style="color:#64748b;font-size:12px;">Harga Jual</span><div style="font-weight:800;color:#1d4ed8;">Rp ${jual.toLocaleString('id-ID')}</div></div>
            <div><span style="color:#64748b;font-size:12px;">Margin Keuntungan</span><div style="font-weight:800;color:#047857;">Rp ${margin.toLocaleString('id-ID')}</div></div>
            <div><span style="color:#64748b;font-size:12px;">Stok / Minimal</span><div style="font-weight:800;">${item.stok ?? 0} / ${item.stok_minimal ?? 0}</div></div>
          </div>
        `;
        backdrop.style.display = 'flex';
      }, true);
    }

    // 3. Tombol "Edit"
    if (/^Edit$/i.test(label)) {
      el.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        const item = findItemFromCard(el);
        if (!item) return;
        modalTitle.textContent = 'Edit Sparepart: ' + (item.nama || '');
        modalSub.textContent = 'Perbarui harga modal (HPP), harga jual, stok, atau informasi rak.';
        detailBody.style.display = 'none';
        crudForm.style.display = 'flex';
        crudForm.action = baseUrl + '/' + item.id;
        methodInp.disabled = true;

        document.getElementById('f_kode').value = item.kode || '';
        document.getElementById('f_rak').value = item.rak || '';
        document.getElementById('f_nama').value = item.nama || '';
        document.getElementById('f_merk').value = item.merk || '';
        document.getElementById('f_tipe').value = item.tipe_kendaraan || item.kendaraan || '';
        document.getElementById('f_hpp').value = item.hpp ?? item.harga_beli ?? 0;
        document.getElementById('f_harga').value = item.harga_jual ?? item.harga ?? 0;
        document.getElementById('f_stok').value = item.stok ?? 0;
        document.getElementById('f_min').value = item.stok_minimal ?? 5;
        backdrop.style.display = 'flex';
      }, true);
    }

    // 4. Tombol "Hapus"
    if (/^Hapus$/i.test(label)) {
      el.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        const item = findItemFromCard(el);
        if (!item) return;
        if (confirm('Yakin ingin menghapus sparepart "' + (item.nama || item.kode) + '"?')) {
          deleteForm.action = baseUrl + '/' + item.id + '/delete';
          deleteForm.submit();
        }
      }, true);
    }
  });

  // 5. Pencarian Real-Time
  const searchInp = document.querySelector('input[placeholder*="Cari SKU"]');
  if (searchInp) {
    searchInp.addEventListener('input', function () {
      const q = (this.value || '').trim().toLowerCase();
      const allDivs = Array.from(document.querySelectorAll('div'));
      const itemCards = allDivs.filter(d => {
        const t = d.textContent || '';
        return t.includes('HPP:') && t.includes('Margin:') && t.includes('Stok / Min:');
      }).filter((d, _, arr) => !arr.some(other => other !== d && d.contains(other)));

      itemCards.forEach(card => {
        card.style.display = (!q || (card.textContent || '').toLowerCase().includes(q)) ? '' : 'none';
      });
    });
  }
});
</script>
{{-- END_HG_SPAREPART_FULL_CRUD_UI --}}


{{-- HG_BULK_IMPORT_MODAL_UI --}}
<div id="hgBulkSpBackdrop" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,0.55);backdrop-filter:blur(3px);z-index:100000;align-items:center;justify-content:center;padding:18px;">
  <div style="background:#ffffff;border:1px solid rgba(37,99,235,0.22);border-radius:22px;max-width:680px;width:100%;padding:24px 26px;box-shadow:0 24px 50px rgba(15,23,42,0.25);max-height:90vh;overflow-y:auto;">
    <div style="display:flex;align-items:center;justify-content:space-between;padding-bottom:14px;margin-bottom:16px;border-bottom:1px solid rgba(37,99,235,0.14);">
      <div>
        <h3 style="margin:0 0 4px 0;font-size:18px;font-weight:800;color:#0f172a;">Import Massal Data Sparepart (Excel / Paste)</h3>
        <p style="margin:0;font-size:12.5px;color:#475569;">Masukkan ratusan produk sekaligus dalam hitungan detik—setelah terinput, Anda tinggal menambahkan foto per kartu.</p>
      </div>
      <button type="button" onclick="document.getElementById('hgBulkSpBackdrop').style.display='none'" style="width:34px;height:34px;border-radius:10px;border:1px solid #cbd5e1;background:#f8fafc;color:#334155;font-weight:800;cursor:pointer;">✕</button>
    </div>

    <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:13px;padding:12px 15px;margin-bottom:16px;font-size:12.5px;color:#1e3a8a;line-height:1.55;">
      <strong>Urutan Kolom Excel / Paste (9 Kolom):</strong><br>
      <code style="background:#ffffff;padding:2px 6px;border-radius:6px;font-size:11.5px;">Kode SKU | Nama Sparepart | Merk | Tipe Kendaraan | HPP | Harga Jual | Stok | Stok Min | Rak</code>
      <div style="margin-top:8px;display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
        <a href="{{ url('/spareparts-template-csv') }}" style="display:inline-flex;align-items:center;padding:5px 12px;border-radius:8px;background:#2563eb;color:#ffffff;text-decoration:none;font-weight:700;font-size:12px;">
          ⬇ Download Template Excel (.CSV)
        </a>
        <span style="font-size:11.5px;color:#475569;">Tips: Bisa langsung blok &amp; Copy (Ctrl+C) dari Excel lalu Paste (Ctrl+V) di kotak bawah!</span>
      </div>
    </div>

    <form id="hgBulkSpForm" action="{{ url(request()->is('admin*') ? '/admin/spareparts-bulk-import' : '/pembina/spareparts-bulk-import') }}" method="POST" enctype="multipart/form-data" style="display:block !important;width:100% !important;">
      @csrf
<input type="hidden" name="harga_modal" value="0">
      <div style="margin-bottom:14px;">
        <label style="display:block;font-size:12.5px;font-weight:800;color:#0f172a;margin-bottom:6px;">
          Cara 1: Copy-Paste Langsung dari Excel / Google Sheets
        </label>
        <textarea name="paste_data" rows="6" placeholder="Paste baris data dari Excel di sini...&#10;Contoh:&#10;SP-OLI-002	Oli Gardan Matic 120ml	AHM	Beat / Vario	14000	20000	25	5	RAK-A01&#10;SP-BUSI-001	Busi NGK CPR8EA-9	NGK	NMAX / Vario 150	18000	28000	30	6	RAK-B03" style="display:block !important;width:100% !important;min-height:140px;padding:11px 13px;border-radius:12px;border:1px solid #bfdbfe;font-family:monospace;font-size:12.5px;line-height:1.5;box-sizing:border-box;"></textarea>
      </div>

      <div style="margin-bottom:18px;padding:12px 14px;border:1px dashed #93c5fd;border-radius:12px;background:#f8fafc;">
        <label style="display:block;font-size:12.5px;font-weight:800;color:#0f172a;margin-bottom:6px;">
          Cara 2: Atau Upload File Excel (.xlsx) / CSV (.csv)
        </label>
        <input type="file" name="import_file" accept=".csv,.xlsx,.txt" style="font-size:12.5px;color:#334155;">
      </div>

      <div style="display:flex;justify-content:flex-end;gap:10px;">
        <button type="button" onclick="document.getElementById('hgBulkSpBackdrop').style.display='none'" style="height:41px;padding:0 18px;border-radius:11px;border:1px solid #cbd5e1;background:#ffffff;color:#334155;font-weight:700;cursor:pointer;">Batal</button>
        <button type="submit" style="height:41px;padding:0 22px;border-radius:11px;border:0;background:linear-gradient(135deg,#10b981,#059669);color:#ffffff;font-weight:800;font-size:13.5px;cursor:pointer;box-shadow:0 8px 18px rgba(5,150,105,0.25);">
          Proses Import Semua Data
        </button>
      </div>
    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  // Sisipkan tombol hijau "Import Excel / Paste" tepat di sebelah kiri tombol "+ Input Data"
  const inputBtn = Array.from(document.querySelectorAll('button, a')).find(el => /\+\s*Input\s*Data/i.test(el.textContent));
  if (inputBtn && !document.getElementById('hgOpenBulkSpBtn')) {
    const bulkBtn = document.createElement('button');
    bulkBtn.type = 'button';
    bulkBtn.id = 'hgOpenBulkSpBtn';
    bulkBtn.textContent = 'Import Excel / Paste';
    bulkBtn.style.cssText = 'height:38px;padding:0 15px;border-radius:11px;border:1px solid #6ee7b7;background:#ecfdf5;color:#047857;font-weight:800;font-size:13px;cursor:pointer;margin-right:8px;white-space:nowrap;';
    bulkBtn.addEventListener('click', function () {
      document.getElementById('hgBulkSpBackdrop').style.display = 'flex';
    });
    inputBtn.parentNode.insertBefore(bulkBtn, inputBtn);
  }
});
</script>
{{-- END_HG_BULK_IMPORT_MODAL_UI --}}


{{-- HG_BULK_DELETE_MODAL_UI --}}
@php
    $activeSpForBulkDel = \Illuminate\Support\Facades\Schema::hasTable('spareparts')
        ? \Illuminate\Support\Facades\DB::table('spareparts')
            ->when(\Illuminate\Support\Facades\Schema::hasColumn('spareparts', 'deleted_at'), fn($q) => $q->whereNull('deleted_at'))
            ->orderByDesc('id')
            ->get()
        : collect();
@endphp

<div id="hgBulkDelBackdrop" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,0.58);backdrop-filter:blur(3px);z-index:100001;align-items:center;justify-content:center;padding:18px;">
  <div style="background:#ffffff;border:1px solid rgba(239,68,68,0.25);border-radius:22px;max-width:720px;width:100%;padding:24px 26px;box-shadow:0 24px 50px rgba(15,23,42,0.28);max-height:90vh;display:flex;flex-direction:column;">
    <div style="display:flex;align-items:center;justify-content:space-between;padding-bottom:14px;margin-bottom:14px;border-bottom:1px solid #fee2e2;">
      <div>
        <h3 style="margin:0 0 4px 0;font-size:18px;font-weight:800;color:#991b1b;">Hapus Massal Data Sparepart (Dengan Pengecualian)</h3>
        <p style="margin:0;font-size:12.5px;color:#475569;">Hilangkan centang pada produk yang ingin <strong>dikecualikan (dipertahankan)</strong>. Hanya item yang tercentang yang akan dihapus.</p>
      </div>
      <button type="button" onclick="document.getElementById('hgBulkDelBackdrop').style.display='none'" style="width:34px;height:34px;border-radius:10px;border:1px solid #cbd5e1;background:#f8fafc;color:#334155;font-weight:800;cursor:pointer;">✕</button>
    </div>

    <div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;justify-content:space-between;margin-bottom:12px;">
      <div style="display:flex;flex-wrap:wrap;gap:6px;">
        <button type="button" onclick="hgToggleAllBulkDel(true)" style="padding:6px 12px;border-radius:8px;border:1px solid #fecaca;background:#fef2f2;color:#b91c1c;font-size:12px;font-weight:700;cursor:pointer;">Centang Semua</button>
        <button type="button" onclick="hgToggleAllBulkDel(false)" style="padding:6px 12px;border-radius:8px;border:1px solid #cbd5e1;background:#f8fafc;color:#334155;font-size:12px;font-weight:700;cursor:pointer;">Kosongkan Semua (Kecualikan Semua)</button>
        <button type="button" onclick="hgSelectOnlyNoPhoto()" style="padding:6px 12px;border-radius:8px;border:1px solid #fde68a;background:#fffbeb;color:#b45309;font-size:12px;font-weight:700;cursor:pointer;">Pilih Hanya yang Tanpa Foto</button>
      </div>
      <input type="text" id="hgBulkDelSearch" onkeyup="hgFilterBulkDelList()" placeholder="Cari SKU / nama untuk dikecualikan..." style="height:34px;padding:4px 11px;border-radius:9px;border:1px solid #cbd5e1;font-size:12.5px;min-width:220px;">
    </div>

    <form id="hgBulkDelForm" action="{{ url(request()->is('admin*') ? '/admin/spareparts-bulk-delete' : '/pembina/spareparts-bulk-delete') }}" method="POST" onsubmit="return hgConfirmBulkDelete()" style="display:flex;flex-direction:column;min-height:0;flex:1;">
      @csrf
<input type="hidden" name="harga_modal" value="0">
      <div id="hgBulkDelList" style="overflow-y:auto;border:1px solid #e2e8f0;border-radius:14px;max-height:360px;margin-bottom:16px;">
        @forelse($activeSpForBulkDel as $spItem)
          @php
            $sId   = $spItem->id;
            $sKode = $spItem->kode_sku ?? $spItem->kode ?? $spItem->sku ?? ('ID-' . $sId);
            $sNama = $spItem->nama_sparepart ?? $spItem->nama ?? 'Sparepart';
            $sMerk = $spItem->merk ?? $spItem->merek ?? '-';
            $sJual = (int) ($spItem->harga_jual ?? $spItem->harga ?? 0);
            $sStok = (int) ($spItem->stok ?? $spItem->jumlah_stok ?? 0);
            $sFoto = $spItem->foto ?? $spItem->gambar ?? $spItem->image ?? '';
            $hasPhoto = !empty($sFoto);
          @endphp
          <label class="hg-bulk-del-row" data-search="{{ strtolower($sKode . ' ' . $sNama . ' ' . $sMerk) }}" data-has-photo="{{ $hasPhoto ? '1' : '0' }}" style="display:flex;align-items:center;justify-content:space-between;gap:12px;padding:10px 14px;border-bottom:1px solid #f1f5f9;cursor:pointer;background:#ffffff;">
            <div style="display:flex;align-items:center;gap:11px;min-width:0;">
              <input type="checkbox" name="delete_ids[]" value="{{ $sId }}" class="hg-bulk-del-cb" checked onchange="hgUpdateBulkDelCounter()" style="width:17px;height:17px;accent-color:#dc2626;cursor:pointer;flex-shrink:0;">
              <div style="min-width:0;">
                <div style="font-size:13px;font-weight:800;color:#0f172a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                  <span style="color:#2563eb;">[{{ $sKode }}]</span> {{ $sNama }}
                </div>
                <div style="font-size:11.5px;color:#64748b;">
                  Merk: {{ $sMerk }} • Harga: Rp {{ number_format($sJual, 0, ',', '.') }} • Stok: {{ $sStok }}
                </div>
              </div>
            </div>
            <span style="flex-shrink:0;padding:3px 9px;border-radius:999px;font-size:10.5px;font-weight:700;{{ $hasPhoto ? 'background:#ecfdf5;color:#047857;' : 'background:#f1f5f9;color:#64748b;' }}">
              {{ $hasPhoto ? 'Ada Foto' : 'No Foto' }}
            </span>
          </label>
        @empty
          <div style="padding:22px;text-align:center;color:#64748b;font-size:13px;">Tidak ada data sparepart aktif.</div>
        @endforelse
      </div>

      <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;">
        <div id="hgBulkDelSummary" style="font-size:12.5px;font-weight:700;color:#334155;">
          Terpilih dihapus: <span id="hgBulkDelCount" style="color:#dc2626;">0</span> item • Dikecualikan (aman): <span id="hgBulkKeepCount" style="color:#059669;">0</span> item
        </div>
        <div style="display:flex;gap:10px;">
          <button type="button" onclick="document.getElementById('hgBulkDelBackdrop').style.display='none'" style="height:40px;padding:0 16px;border-radius:11px;border:1px solid #cbd5e1;background:#ffffff;color:#334155;font-weight:700;cursor:pointer;">Batal</button>
          <button type="submit" style="height:40px;padding:0 20px;border-radius:11px;border:0;background:linear-gradient(135deg,#ef4444,#dc2626);color:#ffffff;font-weight:800;font-size:13px;cursor:pointer;box-shadow:0 8px 18px rgba(220,38,38,0.25);">
            Hapus Item Terpilih
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
function hgUpdateBulkDelCounter() {
  const all = document.querySelectorAll('.hg-bulk-del-cb');
  let del = 0;
  all.forEach(cb => {
    const row = cb.closest('.hg-bulk-del-row');
    if (cb.checked) {
      del++;
      if (row) row.style.background = '#fef2f2';
    } else {
      if (row) row.style.background = '#ffffff';
    }
  });
  const keep = all.length - del;
  const delEl = document.getElementById('hgBulkDelCount');
  const keepEl = document.getElementById('hgBulkKeepCount');
  if (delEl) delEl.textContent = del;
  if (keepEl) keepEl.textContent = keep;
}
function hgToggleAllBulkDel(checked) {
  document.querySelectorAll('.hg-bulk-del-cb').forEach(cb => { cb.checked = checked; });
  hgUpdateBulkDelCounter();
}
function hgSelectOnlyNoPhoto() {
  document.querySelectorAll('.hg-bulk-del-row').forEach(row => {
    const cb = row.querySelector('.hg-bulk-del-cb');
    if (cb) cb.checked = (row.getAttribute('data-has-photo') === '0');
  });
  hgUpdateBulkDelCounter();
}
function hgFilterBulkDelList() {
  const q = (document.getElementById('hgBulkDelSearch').value || '').toLowerCase().trim();
  document.querySelectorAll('.hg-bulk-del-row').forEach(row => {
    const hay = row.getAttribute('data-search') || '';
    row.style.display = (!q || hay.includes(q)) ? 'flex' : 'none';
  });
}
function hgConfirmBulkDelete() {
  const count = document.querySelectorAll('.hg-bulk-del-cb:checked').length;
  if (count === 0) {
    alert('Tidak ada barang yang tercentang untuk dihapus.');
    return false;
  }
  return confirm('Yakin ingin menghapus ' + count + ' produk yang tercentang? Produk yang tidak dicentang tetap aman di katalog.');
}

document.addEventListener('DOMContentLoaded', function () {
  hgUpdateBulkDelCounter();
  const bulkImportBtn = document.getElementById('hgOpenBulkSpBtn');
  const inputBtn = Array.from(document.querySelectorAll('button, a')).find(el => /\+\s*Input\s*Data/i.test(el.textContent));
  const anchor = bulkImportBtn || inputBtn;
  if (anchor && !document.getElementById('hgOpenBulkDelBtn')) {
    const delBtn = document.createElement('button');
    delBtn.type = 'button';
    delBtn.id = 'hgOpenBulkDelBtn';
    delBtn.textContent = 'Hapus Massal';
    delBtn.style.cssText = 'height:38px;padding:0 15px;border-radius:11px;border:1px solid #fecaca;background:#fef2f2;color:#b91c1c;font-weight:800;font-size:13px;cursor:pointer;margin-right:8px;white-space:nowrap;';
    delBtn.addEventListener('click', function () {
      hgUpdateBulkDelCounter();
      document.getElementById('hgBulkDelBackdrop').style.display = 'flex';
    });
    anchor.parentNode.insertBefore(delBtn, anchor);
  }
});
</script>
{{-- END_HG_BULK_DELETE_MODAL_UI --}}
@endsection
