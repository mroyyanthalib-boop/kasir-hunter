@extends('layouts.app')

@section('title', 'Master Sparepart & HPP - Hunter Garage')

@section('content')
@php
  $rows = $spareparts ?? ($items ?? ($data ?? collect()));
  $isInputOpen = request('mode') === 'input' || $errors->any();
@endphp

<div class="hg-ms-wrap">
  <div class="hg-ms-head">
    <div>
      <h2 style="margin:0;border:0;padding:0;">Master Sparepart &amp; HPP</h2>
      <div class="hg-ms-sub">Katalog &amp; pendataan internal sparepart Hunter Garage (khusus Admin &amp; Pembina).</div>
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
<div class="hg-ms-tools">
      <input type="text" id="hgSpSearch" placeholder="Cari SKU, nama, merk, rak..." class="hg-ms-search">
      <button type="button" id="hgBtnToggleInput" class="hg-ms-btn-primary">
        {{ $isInputOpen ? 'Tutup Input Data' : '+ Input Data' }}
      </button>
    </div>
  </div>

  <div id="hgInputPanel" class="hg-ms-form-panel {{ $isInputOpen ? 'is-open' : '' }}">
    <div class="hg-ms-panel-title">
      <div>
        <h3 style="margin:0;">Input Data Master Sparepart</h3>
        <div class="hg-ms-sub">Isi data barang, lokasi rak, stok, HPP, dan harga jual.</div>
      </div>
      <button type="button" id="hgBtnCloseInput" class="hg-ms-btn-soft">Tutup</button>
    </div>

    <form method="POST" action="{{ route('pembina.spareparts.store') }}" enctype="multipart/form-data" class="hg-ms-form">
      @csrf
      <div class="hg-ms-grid-3">
        <div>
          <label>Kode SKU</label>
          <input type="text" name="kode_sku" value="{{ old('kode_sku') }}" placeholder="Contoh: SP-OLI-003" required>
        </div>
        <div>
          <label>Nama Sparepart</label>
          <input type="text" name="nama_sparepart" value="{{ old('nama_sparepart') }}" placeholder="Contoh: Oli Mesin MPX2" required>
        </div>
        <div>
          <label>Kategori</label>
          <input type="text" name="kategori" value="{{ old('kategori') }}" placeholder="Oli / Pengereman / CVT">
        </div>
        <div>
          <label>Merk</label>
          <input type="text" name="merk" value="{{ old('merk') }}" placeholder="AHM / Nissin / Federal">
        </div>
        <div>
          <label>Tipe Kendaraan</label>
          <input type="text" name="tipe_kendaraan" value="{{ old('tipe_kendaraan') }}" placeholder="Vario 125 / Beat / NMAX">
        </div>
        <div>
          <label>Lokasi Rak</label>
          <input type="text" name="lokasi_rak" value="{{ old('lokasi_rak', 'RAK-A1') }}" placeholder="RAK-A1">
        </div>
        <div>
          <label>Satuan</label>
          <input type="text" name="satuan" value="{{ old('satuan', 'pcs') }}" placeholder="pcs / botol / set">
        </div>
        <div>
          <label>Stok Minimum</label>
          <input type="number" name="stok_minimum" value="{{ old('stok_minimum', 5) }}" min="0">
        </div>
        <div>
          <label>Stok Awal</label>
          <input type="number" name="stok_awal" value="{{ old('stok_awal', 0) }}" min="0">
        </div>
        <div>
          <label>Harga Modal / HPP (Rp)</label>
          <input type="number" name="harga_modal" value="{{ old('harga_modal', 0) }}" min="0">
        </div>
        <div>
          <label>Harga Jual (Rp)</label>
          <input type="number" name="harga_jual" value="{{ old('harga_jual', 0) }}" min="0">
        </div>
        <div>
          <label>Foto Sparepart</label>
          <input type="file" name="foto" accept="image/*">
        </div>
      </div>

      <div class="hg-ms-form-actions">
        <button type="submit" class="hg-ms-btn-primary">Simpan Sparepart</button>
      </div>
    </form>
  </div>

  <div class="hg-ms-catalog" id="hgSpCatalog">
    @forelse($rows as $sp)
      @php
        $sku = $sp->kode_sku ?? ($sp->sku ?? '-');
        $nama = $sp->nama_sparepart ?? ($sp->nama ?? 'Sparepart');
        $merk = $sp->merk ?? 'Umum';
        $tipe = $sp->tipe_kendaraan ?? ($sp->kategori ?? 'All Unit');
        $rak = $sp->lokasi_rak ?? '-';
        $hpp = (float) ($sp->harga_modal ?? 0);
        $jual = (float) ($sp->harga_jual ?? 0);
        $margin = $jual - $hpp;
        $stok = (int) ($sp->stok ?? ($sp->stok_awal ?? 0));
        $minStok = (int) ($sp->stok_minimum ?? 5);
        $rawFoto = $sp->foto ?? null;
        $fotoUrl = null;
        if (!empty($rawFoto)) {
            if (str_starts_with($rawFoto, 'http')) {
                $fotoUrl = $rawFoto;
            } elseif (file_exists(public_path('images/sparepart/' . basename($rawFoto)))) {
                $fotoUrl = asset('images/sparepart/' . basename($rawFoto));
            } elseif (file_exists(public_path('images/produk/' . basename($rawFoto)))) {
                $fotoUrl = asset('images/produk/' . basename($rawFoto));
            } else {
                $fotoUrl = asset('storage/' . ltrim($rawFoto, '/'));
            }
        }
        $searchText = strtolower($sku . ' ' . $nama . ' ' . $merk . ' ' . $tipe . ' ' . $rak);
      @endphp

      <article class="hg-ms-card" data-search="{{ $searchText }}">
        <div class="hg-ms-thumb">
          @if($fotoUrl)
            <img src="{{ $fotoUrl }}" alt="{{ $nama }}" loading="lazy">
          @else
            <div class="hg-ms-noimg">No Foto</div>
          @endif
          <span class="hg-ms-sku">{{ $sku }}</span>
        </div>

        <div class="hg-ms-body">
          <div class="hg-ms-top-line">
            <h3 class="hg-ms-title">{{ $nama }}</h3>
            <span class="hg-ms-price">Rp {{ number_format($jual, 0, ',', '.') }}</span>
          </div>

          <div class="hg-ms-subline">{{ $merk }} &bull; {{ $tipe }}</div>

          <div class="hg-ms-meta">
            <div><span>HPP:</span> <strong>Rp {{ number_format($hpp, 0, ',', '.') }}</strong></div>
            <div><span>Margin:</span> <strong>Rp {{ number_format($margin, 0, ',', '.') }}</strong></div>
            <div><span>Rak:</span> <strong>{{ $rak }}</strong></div>
            <div><span>Stok / Min:</span> <strong>{{ $stok }} / {{ $minStok }}</strong></div>
          </div>

          <div class="hg-ms-actions">
            @if(\Illuminate\Support\Facades\Route::has('pembina.spareparts.show'))
              <a href="{{ route('pembina.spareparts.show', $sp->id) }}" class="hg-ms-chip-btn">Detail</a>
            @endif
            @if(\Illuminate\Support\Facades\Route::has('pembina.spareparts.edit'))
              <a href="{{ route('pembina.spareparts.edit', $sp->id) }}" class="hg-ms-chip-btn">Edit</a>
            @endif
            @if(\Illuminate\Support\Facades\Route::has('pembina.spareparts.destroy'))
              <form method="POST" action="{{ route('pembina.spareparts.destroy', $sp->id) }}" onsubmit="return confirm('Hapus sparepart ini?')" style="display:inline;margin:0;">
                @csrf
<input type="hidden" name="harga_modal" value="0">
                @method('DELETE')
                <button type="submit" class="hg-ms-chip-btn hg-ms-chip-del">Hapus</button>
              </form>
            @endif
          </div>
        </div>
      </article>
    @empty
      <div class="hg-ms-empty">Belum ada data master sparepart. Klik <strong>+ Input Data</strong> untuk menambahkan data baru.</div>
    @endforelse
  </div>
</div>

<style>
  .hg-ms-wrap { display: flex; flex-direction: column; gap: 20px; }
  .hg-ms-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px; padding-bottom: 14px; border-bottom: 1px solid rgba(37,99,235,0.16); }
  .hg-ms-sub { font-size: 13px; color: #475569; margin-top: 3px; }
  .hg-ms-tools { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
  .hg-ms-search { width: 245px !important; padding: 9px 13px !important; border-radius: 10px !important; border: 1px solid rgba(37,99,235,0.28) !important; background: #fff !important; font-size: 13px !important; }

  .hg-ms-btn-primary { display: inline-flex; align-items: center; justify-content: center; padding: 10px 18px !important; border-radius: 11px !important; border: 0 !important; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important; color: #ffffff !important; font-weight: 700 !important; font-size: 13px !important; cursor: pointer; box-shadow: 0 8px 18px rgba(37,99,235,0.25) !important; width: auto !important; min-width: 0 !important; transition: transform 0.16s ease, box-shadow 0.16s ease; }
  .hg-ms-btn-primary:hover { transform: translateY(-1px); box-shadow: 0 12px 22px rgba(37,99,235,0.32) !important; }
  .hg-ms-btn-soft { display: inline-flex; align-items: center; justify-content: center; padding: 8px 14px !important; border-radius: 10px !important; background: #eff6ff !important; color: #1d4ed8 !important; border: 1px solid rgba(37,99,235,0.26) !important; font-weight: 700 !important; font-size: 12.5px !important; cursor: pointer; box-shadow: none !important; width: auto !important; min-width: 0 !important; }

  .hg-ms-form-panel { display: none; background: #eff6ff; border: 1px solid rgba(37,99,235,0.24); border-radius: 16px; padding: 18px 20px; }
  .hg-ms-form-panel.is-open { display: block; animation: fadeSlide 0.22s ease; }
  .hg-ms-panel-title { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding-bottom: 12px; margin-bottom: 16px; border-bottom: 1px solid rgba(37,99,235,0.16); }
  .hg-ms-form { display: block !important; grid-template-columns: none !important; margin: 0 !important; }
  .hg-ms-grid-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px 16px; }
  .hg-ms-grid-3 > div { display: flex; flex-direction: column; gap: 6px; }
  .hg-ms-form-actions { margin-top: 18px; padding-top: 14px; border-top: 1px solid rgba(37,99,235,0.14); display: flex; gap: 10px; }

  .hg-ms-catalog { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
  .hg-ms-card { background: #ffffff; border: 1px solid rgba(37,99,235,0.16); border-radius: 18px; overflow: hidden; box-shadow: 0 10px 24px rgba(30,58,138,0.07); display: flex; flex-direction: column; transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.2s ease, border-color 0.2s ease; }
  .hg-ms-card:hover { transform: translateY(-4px); border-color: rgba(37,99,235,0.38); box-shadow: 0 16px 32px rgba(37,99,235,0.14); }

  .hg-ms-thumb { position: relative; height: 175px; background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); display: flex; align-items: center; justify-content: center; overflow: hidden; }
  .hg-ms-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
  .hg-ms-noimg { font-size: 13px; font-weight: 700; color: #1d4ed8; background: rgba(255,255,255,0.88); padding: 6px 12px; border-radius: 999px; }
  .hg-ms-sku { position: absolute; top: 10px; left: 10px; background: rgba(255,255,255,0.94); color: #1e3a8a; border: 1px solid rgba(37,99,235,0.22); padding: 4px 10px; border-radius: 999px; font-size: 11px; font-weight: 800; }

  .hg-ms-body { padding: 16px; display: flex; flex-direction: column; gap: 10px; flex: 1; }
  .hg-ms-top-line { display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; }
  .hg-ms-title { margin: 0 !important; font-size: 15.5px !important; font-weight: 800 !important; color: #0f172a !important; line-height: 1.3; }
  .hg-ms-price { font-size: 14px; font-weight: 800; color: #1d4ed8; white-space: nowrap; }
  .hg-ms-subline { font-size: 12.5px; color: #475569; font-weight: 500; }

  .hg-ms-meta { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 6px 10px; padding: 10px 12px; border-radius: 12px; background: #eff6ff; border: 1px solid rgba(37,99,235,0.14); font-size: 12px; color: #1e3a8a; }
  .hg-ms-meta strong { color: #0f172a; }

  .hg-ms-actions { margin-top: auto; padding-top: 8px; display: flex; flex-wrap: wrap; gap: 8px; }
  .hg-ms-chip-btn { display: inline-flex; align-items: center; justify-content: center; padding: 7px 12px !important; border-radius: 9px !important; background: #eff6ff !important; color: #1d4ed8 !important; border: 1px solid rgba(37,99,235,0.25) !important; font-size: 12px !important; font-weight: 700 !important; text-decoration: none; cursor: pointer; box-shadow: none !important; min-width: 0 !important; width: auto !important; }
  .hg-ms-chip-btn:hover { background: #2563eb !important; color: #ffffff !important; }
  .hg-ms-chip-del { background: #ffe4e6 !important; color: #be123c !important; border-color: rgba(190,18,60,0.25) !important; }
  .hg-ms-chip-del:hover { background: #e11d48 !important; color: #ffffff !important; }

  .hg-ms-empty { grid-column: 1 / -1; text-align: center; padding: 30px 18px; border-radius: 16px; background: #eff6ff; color: #1e3a8a; font-size: 13.5px; }

  @media (max-width: 1050px) { .hg-ms-catalog { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
  @media (max-width: 900px) { .hg-ms-grid-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
  @media (max-width: 680px) { .hg-ms-catalog, .hg-ms-grid-3 { grid-template-columns: 1fr; } .hg-ms-search { width: 100% !important; } }
</style>

<script>
  (function () {
    const toggleBtn = document.getElementById('hgBtnToggleInput');
    const closeBtn = document.getElementById('hgBtnCloseInput');
    const panel = document.getElementById('hgInputPanel');
    function syncToggle(open) {
      if (!panel) return;
      panel.classList.toggle('is-open', open);
      if (toggleBtn) toggleBtn.textContent = open ? 'Tutup Input Data' : '+ Input Data';
    }
    if (toggleBtn && panel) {
      toggleBtn.addEventListener('click', function () {
        syncToggle(!panel.classList.contains('is-open'));
      });
    }
    if (closeBtn && panel) {
      closeBtn.addEventListener('click', function () {
        syncToggle(false);
      });
    }
    const searchInp = document.getElementById('hgSpSearch');
    const cards = Array.from(document.querySelectorAll('#hgSpCatalog .hg-ms-card'));
    if (searchInp && cards.length) {
      searchInp.addEventListener('input', function () {
        const q = this.value.trim().toLowerCase();
        cards.forEach(card => {
          const hay = card.getAttribute('data-search') || '';
          card.style.display = (!q || hay.includes(q)) ? '' : 'none';
        });
      });
    }
  })();
</script>





{{-- HG_ADMIN_SPAREPART_JS_FIX --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
  const isAdmin = window.location.pathname.startsWith('/admin');
  const basePrefix = isAdmin ? '/admin/spareparts' : '/pembina/spareparts';

  // 1. Pastikan seluruh <form> di halaman sparepart mengarah ke prefix yang sesuai (/admin/spareparts)
  document.querySelectorAll('form').forEach(fm => {
    const act = fm.getAttribute('action') || '';
    if (act.includes('/pembina/spareparts') && isAdmin) {
      fm.setAttribute('action', act.replace('/pembina/spareparts', '/admin/spareparts'));
    }
  });

  // 2. Pastikan pencarian real-time (Cari SKU, nama, merk, rak...) langsung memfilter kartu sparepart
  const searchInp = document.querySelector('input[placeholder*="Cari SKU"], input[placeholder*="cari" i]');
  if (searchInp) {
    searchInp.addEventListener('input', function () {
      const q = (this.value || '').trim().toLowerCase();
      // Cari semua kartu item sparepart (yang memiliki tombol Detail / Edit / Hapus)
      const cards = Array.from(document.querySelectorAll('div, article, section')).filter(el => {
        const txt = el.textContent || '';
        return txt.includes('HPP:') && txt.includes('Margin:') && txt.includes('Stok / Min:') && el.querySelector('button, a');
      });
      // Ambil elemen kartu terluar per item (yang tidak membungkus kartu lain)
      const itemCards = cards.filter(c => !cards.some(other => other !== c && c.contains(other)));
      itemCards.forEach(card => {
        const match = !q || (card.textContent || '').toLowerCase().includes(q);
        card.style.display = match ? '' : 'none';
      });
    });
  }

  // 3. Pastikan tombol "+ Input Data", "Detail", "Edit", dan "Hapus" selalu merespons klik meski modal bawaan tertutup/konflik CSS
  const inputBtn = Array.from(document.querySelectorAll('button, a')).find(el => /\+\s*Input\s*Data/i.test(el.textContent));
  if (inputBtn) {
    inputBtn.addEventListener('click', function () {
      // Cari modal tambah data yang tersembunyi di halaman dan paksa tampil
      const modals = Array.from(document.querySelectorAll('[id*="modal" i], [id*="tambah" i], [id*="create" i], .modal, [role="dialog"]'));
      const createModal = modals.find(m => /tambah|input\s*sparepart|sparepart\s*baru/i.test(m.textContent) && m.querySelector('form'));
      if (createModal) {
        const fm = createModal.querySelector('form');
        if (fm) {
          fm.setAttribute('action', basePrefix);
          const methodInp = fm.querySelector('input[name="_method"]');
          if (methodInp) methodInp.remove();
        }
        createModal.style.display = 'flex';
        createModal.style.opacity = '1';
        createModal.style.visibility = 'visible';
        createModal.classList.remove('hidden');
      }
    });
  }

  // Perbaiki URL endpoint fetch/JS global jika menggunakan /pembina/spareparts
  const origFetch = window.fetch;
  window.fetch = function (resource, init) {
    if (isAdmin && typeof resource === 'string' && resource.includes('/pembina/spareparts')) {
      resource = resource.replace('/pembina/spareparts', '/admin/spareparts');
    }
    return origFetch.call(this, resource, init);
  };
});
</script>
{{-- END_HG_ADMIN_SPAREPART_JS_FIX --}}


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
