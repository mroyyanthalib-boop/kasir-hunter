@extends('layouts.app')

@section('title', 'Audit & Kartu Stok - Hunter Garage')

@section('content')
@php
  $sparepartList = $spareparts ?? ($items ?? ($produks ?? collect()));
  $mutasiList = $mutasis ?? ($kartuStok ?? ($logs ?? ($audits ?? collect())));
  $storeOpnameUrl = \Illuminate\Support\Facades\Route::has('pembina.opname.store')
      ? route('pembina.opname.store')
      : (\Illuminate\Support\Facades\Route::has('pembina.audit.store')
          ? route('pembina.audit.store')
          : url((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'stock-opname'));
@endphp

<div class="hg-au-page">
  @if(session('error'))
    <div class="hg-au-alert-err">{{ session('error') }}</div>
  @endif
  @if($errors->any())
    <div class="hg-au-alert-err">{{ $errors->first() }}</div>
  @endif

  {{-- Kartu 1: Input Stock Opname --}}
  <section class="hg-au-card">
    <div class="hg-au-head">
      <div>
        <h2 class="hg-au-title">Input Stock Opname (Penyesuaian Fisik)</h2>
        <p class="hg-au-sub">Catat hasil pengecekan stok fisik gudang dan selisih barang Hunter Garage.</p>
      </div>
      <span class="hg-au-badge">{{ count($sparepartList) }} Item</span>
    </div>

    <form method="POST" action="{{ $storeOpnameUrl }}" class="hg-au-form-box" id="hgOpnameForm">
      @csrf
      <div class="hg-au-grid-3">
        <div class="hg-au-field">
          <label class="hg-au-label" for="hgSparepartSearch">Sparepart</label>
          <div class="hg-sp-box" id="hgSparepartCombobox">
            <select name="sparepart_id" id="hgSparepartSelect" class="hg-sp-hidden-select" required>
              <option value="">-- Pilih Sparepart --</option>
              @foreach($sparepartList as $sp)
                @php
                  $spId = $sp->id ?? '';
                  $spSku = $sp->kode_sku ?? ($sp->sku ?? '-');
                  $spNama = $sp->nama_sparepart ?? ($sp->nama ?? 'Sparepart');
                  $spStok = $sp->stok ?? ($sp->stok_awal ?? 0);
                @endphp
                <option value="{{ $spId }}" data-sku="{{ $spSku }}" data-nama="{{ $spNama }}" data-stok="{{ $spStok }}" {{ (string) old('sparepart_id') === (string) $spId ? 'selected' : '' }}>
                  [{{ $spSku }}] {{ $spNama }} (Stok Sistem: {{ $spStok }})
                </option>
              @endforeach
            </select>

            <div class="hg-sp-field-wrap">
              <input type="text" id="hgSparepartSearch" class="hg-au-control hg-sp-search" placeholder="Ketik SKU atau nama sparepart..." autocomplete="off">
              <button type="button" id="hgSparepartClear" class="hg-sp-clear" title="Hapus pilihan" aria-label="Hapus pilihan">&times;</button>
            </div>

            <div id="hgSparepartMenu" class="hg-sp-dropdown" role="listbox"></div>
          </div>
        </div>

        <div class="hg-au-field">
          <label class="hg-au-label" for="hgStokFisik">Stok Fisik</label>
          <input type="number" id="hgStokFisik" name="stok_fisik" value="{{ old('stok_fisik') }}" min="0" placeholder="0" class="hg-au-control" required>
        </div>

        <div class="hg-au-field">
          <label class="hg-au-label" for="hgAlasanSelisih">Alasan Selisih</label>
          <input type="text" id="hgAlasanSelisih" name="alasan_selisih" value="{{ old('alasan_selisih') }}" placeholder="Contoh: Barang rusak / selisih hitung" class="hg-au-control">
        </div>
      </div>

      <div class="hg-au-actions">
        <button type="submit" class="hg-au-submit">Simpan Stock Opname</button>
      </div>
    </form>
  </section>

  {{-- Kartu 2: Kartu Stok / Mutasi Keluar-Masuk --}}
  <section class="hg-au-card">
    <div class="hg-au-head">
      <div>
        <h2 class="hg-au-title">Kartu Stok / Mutasi Keluar-Masuk</h2>
        <p class="hg-au-sub">Riwayat perubahan stok masuk, keluar, dan penyesuaian stock opname.</p>
      </div>
      <span class="hg-au-badge">{{ count($mutasiList) }} Mutasi</span>
    </div>

    <div class="hg-au-table-box">
      <table class="hg-au-table">
        <thead>
          <tr>
            <th>Waktu</th>
            <th>SKU / Barang</th>
            <th>Jenis</th>
            <th>Perubahan</th>
            <th>Sebelum &rarr; Sesudah</th>
            <th>Referensi</th>
            <th>Petugas</th>
            <th>Catatan</th>
          </tr>
        </thead>
        <tbody>
          @forelse($mutasiList as $m)
            @php
              $waktu = $m->created_at ?? ($m->waktu ?? '-');
              $skuBarang = $m->sku_barang ?? ($m->nama_barang ?? ($m->sparepart_nama ?? '-'));
              $jenis = strtoupper((string) ($m->jenis ?? ($m->tipe ?? 'OPNAME')));
              $perubahan = $m->perubahan ?? ($m->selisih ?? ($m->jumlah ?? 0));
              $sebelum = $m->stok_sebelum ?? ($m->sebelum ?? '-');
              $sesudah = $m->stok_sesudah ?? ($m->sesudah ?? '-');
              $ref = $m->referensi ?? ($m->kode_referensi ?? '-');
              $petugas = $m->petugas ?? ($m->user_name ?? '-');
              $catatan = $m->catatan ?? ($m->alasan_selisih ?? ($m->keterangan ?? '-'));
            @endphp
            <tr>
              <td class="hg-au-dim">{{ $waktu }}</td>
              <td class="hg-au-bold">{{ $skuBarang }}</td>
              <td><span class="hg-au-chip">{{ $jenis }}</span></td>
              <td class="hg-au-accent">{{ $perubahan }}</td>
              <td class="hg-au-dim"><strong>{{ $sebelum ?? $stokSebelum ?? $stok_sebelum ?? 0 }}</strong> &rarr; <strong>{{ $sesudah ?? $stokSesudah ?? $stok_sesudah ?? (($sebelum ?? 0) + (int) ($perubahan ?? 0)) }}</strong></td>
              <td class="hg-au-dim">{{ $ref }}</td>
              <td class="hg-au-dim">{{ $petugas }}</td>
              <td class="hg-au-dim">{{ $catatan }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="hg-au-empty">Belum ada mutasi stok.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
</div>

<style>
  .hg-au-page {
    display: flex !important;
    flex-direction: column !important;
    gap: 24px !important;
  }

  .hg-au-alert-err {
    padding: 12px 16px;
    border-radius: 12px;
    background: #fef2f2;
    border: 1px solid #fca5a5;
    color: #991b1b;
    font-size: 13px;
    font-weight: 700;
  }

  .hg-au-card {
    background: #ffffff !important;
    border: 1px solid rgba(37, 99, 235, 0.16) !important;
    border-radius: 20px !important;
    padding: 24px 26px !important;
    box-shadow: 0 12px 28px rgba(30, 58, 138, 0.08) !important;
    margin-bottom: 0 !important;
  }

  .hg-au-head {
    display: flex !important;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding-bottom: 15px;
    margin-bottom: 18px;
    border-bottom: 1px solid rgba(37, 99, 235, 0.14);
  }

  .hg-au-title {
    margin: 0 0 4px 0 !important;
    padding: 0 !important;
    border: 0 !important;
    font-size: 18px !important;
    font-weight: 800 !important;
    color: #0f172a !important;
  }

  .hg-au-sub {
    margin: 0 !important;
    font-size: 13px !important;
    color: #475569 !important;
  }

  .hg-au-badge {
    display: inline-flex;
    align-items: center;
    padding: 5px 13px;
    border-radius: 999px;
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid rgba(37, 99, 235, 0.24);
    font-size: 12px;
    font-weight: 800;
  }

  .hg-au-form-box {
    display: block !important;
    grid-template-columns: none !important;
    margin: 0 !important;
    padding: 18px 20px !important;
    border-radius: 16px !important;
    background: linear-gradient(135deg, #eff6ff 0%, #f8faff 100%) !important;
    border: 1px solid rgba(37, 99, 235, 0.16) !important;
  }

  .hg-au-grid-3 {
    display: grid !important;
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    gap: 16px 18px !important;
    align-items: start;
  }

  .hg-au-field {
    display: flex !important;
    flex-direction: column !important;
    gap: 6px !important;
    min-width: 0;
  }

  .hg-au-label {
    display: block !important;
    margin: 0 !important;
    font-size: 12.5px !important;
    font-weight: 700 !important;
    color: #1e3a8a !important;
  }

  .hg-au-control {
    display: block !important;
    width: 100% !important;
    height: 38px !important;
    padding: 8px 12px !important;
    border-radius: 10px !important;
    border: 1px solid rgba(37, 99, 235, 0.26) !important;
    background: #ffffff !important;
    color: #0f172a !important;
    font-size: 13px !important;
    box-sizing: border-box !important;
  }

  .hg-au-control:focus {
    outline: none !important;
    border-color: #2563eb !important;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.16) !important;
  }

  .hg-sp-box {
    position: relative;
    width: 100%;
  }

  select.hg-sp-hidden-select,
  .hg-sp-box select {
    display: none !important;
    visibility: hidden !important;
    position: absolute !important;
    width: 0 !important;
    height: 0 !important;
    opacity: 0 !important;
    pointer-events: none !important;
  }

  .hg-sp-field-wrap {
    position: relative;
    display: flex;
    align-items: center;
    width: 100%;
  }

  .hg-sp-search {
    padding-right: 34px !important;
  }

  button.hg-sp-clear {
    position: absolute !important;
    right: 8px !important;
    top: 50% !important;
    transform: translateY(-50%) !important;
    width: 22px !important;
    height: 22px !important;
    min-width: 22px !important;
    padding: 0 !important;
    margin: 0 !important;
    border: 0 !important;
    border-radius: 6px !important;
    background: #eff6ff !important;
    color: #1d4ed8 !important;
    font-size: 14px !important;
    font-weight: 700 !important;
    line-height: 1 !important;
    box-shadow: none !important;
    cursor: pointer;
    display: none !important;
    align-items: center;
    justify-content: center;
  }

  button.hg-sp-clear.is-visible {
    display: inline-flex !important;
  }

  button.hg-sp-clear:hover {
    background: #dbeafe !important;
    color: #1e3a8a !important;
  }

  .hg-sp-dropdown {
    display: none;
    position: absolute;
    top: calc(100% + 6px);
    left: 0;
    right: 0;
    max-height: 250px;
    overflow-y: auto;
    background: #ffffff;
    border: 1px solid rgba(37, 99, 235, 0.24);
    border-radius: 12px;
    box-shadow: 0 14px 30px rgba(30, 58, 138, 0.14);
    padding: 6px;
    z-index: 80;
  }

  .hg-sp-dropdown.is-open {
    display: block;
  }

  .hg-sp-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 8px 10px;
    border-radius: 9px;
    cursor: pointer;
    transition: background 0.12s ease;
  }

  .hg-sp-item:hover,
  .hg-sp-item.is-active {
    background: #eff6ff;
  }

  .hg-sp-item-left {
    display: flex;
    flex-direction: column;
    gap: 2px;
    min-width: 0;
  }

  .hg-sp-item-sku {
    font-size: 11px;
    font-weight: 800;
    color: #2563eb;
  }

  .hg-sp-item-name {
    font-size: 12.5px;
    font-weight: 700;
    color: #0f172a;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .hg-sp-item-stock {
    flex-shrink: 0;
    padding: 3px 8px;
    border-radius: 999px;
    background: #dbeafe;
    color: #1e3a8a;
    font-size: 11px;
    font-weight: 800;
  }

  .hg-sp-none {
    padding: 12px;
    text-align: center;
    font-size: 12px;
    color: #64748b;
  }

  .hg-au-actions {
    display: flex !important;
    justify-content: flex-end !important;
    margin-top: 16px !important;
    padding-top: 14px;
    border-top: 1px solid rgba(37, 99, 235, 0.12);
  }

  button.hg-au-submit {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: auto !important;
    min-width: 175px !important;
    height: 38px !important;
    padding: 0 20px !important;
    border-radius: 10px !important;
    border: 0 !important;
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important;
    color: #ffffff !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    cursor: pointer;
    box-shadow: 0 8px 18px rgba(37, 99, 235, 0.24) !important;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
  }

  button.hg-au-submit:hover {
    transform: translateY(-1px);
    box-shadow: 0 11px 22px rgba(37, 99, 235, 0.32) !important;
  }

  .hg-au-table-box {
    overflow-x: auto;
    border-radius: 14px;
    border: 1px solid rgba(37, 99, 235, 0.16);
  }

  .hg-au-table {
    width: 100% !important;
    margin: 0 !important;
    border: 0 !important;
    border-radius: 0 !important;
    background: #ffffff !important;
  }

  .hg-au-chip {
    display: inline-flex;
    padding: 3px 9px;
    border-radius: 7px;
    background: #dbeafe;
    color: #1e3a8a;
    font-size: 11px;
    font-weight: 800;
  }

  .hg-au-bold { font-weight: 700; color: #0f172a; }
  .hg-au-accent { font-weight: 800; color: #1d4ed8; }
  .hg-au-dim { color: #475569; }
  .hg-au-empty { text-align: center; padding: 24px 14px !important; color: #64748b !important; font-size: 13px !important; }

  @media (max-width: 900px) {
    .hg-au-grid-3 { grid-template-columns: 1fr !important; }
    .hg-au-actions { justify-content: stretch !important; }
    button.hg-au-submit { width: 100% !important; }
  }
</style>

<script>
  (function () {
    const selectEl = document.getElementById('hgSparepartSelect');
    const searchEl = document.getElementById('hgSparepartSearch');
    const menuEl = document.getElementById('hgSparepartMenu');
    const clearBtn = document.getElementById('hgSparepartClear');
    const formEl = document.getElementById('hgOpnameForm');
    if (!selectEl || !searchEl || !menuEl || !clearBtn) return;

    const items = Array.from(selectEl.options)
      .filter(opt => opt.value !== '')
      .map(opt => ({
        value: opt.value,
        sku: opt.dataset.sku || '-',
        nama: opt.dataset.nama || opt.textContent.trim(),
        stok: opt.dataset.stok ?? 0,
        label: opt.textContent.trim()
      }));

    let activeIndex = -1;
    let filtered = items.slice();

    function syncClearBtn() {
      if (searchEl.value.trim().length > 0 || selectEl.value !== '') {
        clearBtn.classList.add('is-visible');
      } else {
        clearBtn.classList.remove('is-visible');
      }
    }

    function selectItem(item) {
      selectEl.value = item.value;
      searchEl.value = `[${item.sku}] ${item.nama}`;
      selectEl.dispatchEvent(new Event('change', { bubbles: true }));
      syncClearBtn();
      closeMenu();
    }

    function renderMenu() {
      const q = searchEl.value.trim().toLowerCase();
      filtered = q === ''
        ? items.slice()
        : items.filter(it =>
            it.sku.toLowerCase().includes(q) ||
            it.nama.toLowerCase().includes(q) ||
            it.label.toLowerCase().includes(q)
          );

      activeIndex = filtered.length > 0 ? 0 : -1;
      menuEl.innerHTML = '';

      if (filtered.length === 0) {
        const empty = document.createElement('div');
        empty.className = 'hg-sp-none';
        empty.textContent = 'Sparepart tidak ditemukan.';
        menuEl.appendChild(empty);
        return;
      }

      filtered.forEach((it, idx) => {
        const row = document.createElement('div');
        row.className = 'hg-sp-item' + (idx === activeIndex ? ' is-active' : '');
        row.setAttribute('role', 'option');

        const left = document.createElement('div');
        left.className = 'hg-sp-item-left';

        const sku = document.createElement('span');
        sku.className = 'hg-sp-item-sku';
        sku.textContent = it.sku;

        const nama = document.createElement('span');
        nama.className = 'hg-sp-item-name';
        nama.textContent = it.nama;

        left.appendChild(sku);
        left.appendChild(nama);

        const stock = document.createElement('span');
        stock.className = 'hg-sp-item-stock';
        stock.textContent = `Stok: ${it.stok}`;

        row.appendChild(left);
        row.appendChild(stock);

        row.addEventListener('mousedown', function (e) {
          e.preventDefault();
          selectItem(it);
        });

        menuEl.appendChild(row);
      });
    }

    function highlightActive() {
      const rows = menuEl.querySelectorAll('.hg-sp-item');
      rows.forEach((r, idx) => {
        r.classList.toggle('is-active', idx === activeIndex);
        if (idx === activeIndex) {
          r.scrollIntoView({ block: 'nearest' });
        }
      });
    }

    function openMenu() {
      renderMenu();
      menuEl.classList.add('is-open');
    }

    function closeMenu() {
      menuEl.classList.remove('is-open');
    }

    if (selectEl.value !== '') {
      const initial = items.find(i => String(i.value) === String(selectEl.value));
      if (initial) {
        searchEl.value = `[${initial.sku}] ${initial.nama}`;
      }
    }
    syncClearBtn();

    searchEl.addEventListener('focus', openMenu);
    searchEl.addEventListener('input', function () {
      selectEl.value = '';
      syncClearBtn();
      openMenu();
    });

    searchEl.addEventListener('keydown', function (e) {
      if (!menuEl.classList.contains('is-open') && (e.key === 'ArrowDown' || e.key === 'ArrowUp')) {
        openMenu();
        return;
      }
      if (e.key === 'ArrowDown') {
        e.preventDefault();
        if (filtered.length > 0) {
          activeIndex = (activeIndex + 1) % filtered.length;
          highlightActive();
        }
      } else if (e.key === 'ArrowUp') {
        e.preventDefault();
        if (filtered.length > 0) {
          activeIndex = (activeIndex - 1 + filtered.length) % filtered.length;
          highlightActive();
        }
      } else if (e.key === 'Enter') {
        if (menuEl.classList.contains('is-open') && activeIndex >= 0 && filtered[activeIndex]) {
          e.preventDefault();
          selectItem(filtered[activeIndex]);
        }
      } else if (e.key === 'Escape') {
        closeMenu();
      }
    });

    clearBtn.addEventListener('click', function () {
      selectEl.value = '';
      searchEl.value = '';
      syncClearBtn();
      openMenu();
      searchEl.focus();
    });

    if (formEl) {
      formEl.addEventListener('submit', function (e) {
        if (!selectEl.value) {
          e.preventDefault();
          openMenu();
          searchEl.focus();
        }
      });
    }

    document.addEventListener('click', function (e) {
      if (!e.target.closest('#hgSparepartCombobox')) {
        closeMenu();
      }
    });
  })();
</script>




@endsection
