@extends('layouts.app')

@section('title', 'Dashboard Admin - Hunter Garage')

@section('content')
@php
  $rawTrx = $transaksiHariIni ?? $jumlahTransaksi ?? 0;
  $trxCount = is_iterable($rawTrx) ? count($rawTrx) : (is_numeric($rawTrx) ? (int) $rawTrx : 0);

  $rawOmzet = $pemasukanHariIni ?? $omzetHariIni ?? 0;
  $omzetHariIni = is_iterable($rawOmzet)
      ? (float) collect($rawOmzet)->sum(fn($r) => (float) (is_array($r) ? ($r['total'] ?? $r['nominal'] ?? 0) : ($r->total ?? $r->nominal ?? 0)))
      : (is_numeric($rawOmzet) ? (float) $rawOmzet : 0.0);

  $rawWo = $kendaraanServis ?? $workOrders ?? $woAktif ?? $kendaraanSedangDiservis ?? [];
  $woAktifList = is_iterable($rawWo) ? collect($rawWo) : collect();
  $woCount = is_numeric($kendaraanSedangDiservis ?? null)
      ? (int) $kendaraanSedangDiservis
      : $woAktifList->count();

  $rawLow = $stokMenipisList ?? $lowStocks ?? $sparepartMenipis ?? (is_iterable($stokMenipis ?? null) ? $stokMenipis : []);
  $lowStockList = is_iterable($rawLow) ? collect($rawLow) : collect();
  $lowStockCount = is_numeric($stokMenipis ?? null)
      ? (int) $stokMenipis
      : $lowStockList->count();
@endphp

<div class="hg-ad-page">
  {{-- Ringkasan KPI 4 Kolom --}}
  <section class="hg-ad-kpi-grid">
    <div class="hg-ad-kpi">
      <div class="hg-ad-kpi-top">
        <span class="hg-ad-kpi-lbl">Transaksi Hari Ini</span>
        <span class="hg-ad-kpi-pill">POS</span>
      </div>
      <div class="hg-ad-kpi-val">{{ number_format($trxCount, 0, ',', '.') }}</div>
      <div class="hg-ad-kpi-foot">Nota selesai hari ini</div>
    </div>

    <div class="hg-ad-kpi">
      <div class="hg-ad-kpi-top">
        <span class="hg-ad-kpi-lbl">Pemasukan Hari Ini</span>
        <span class="hg-ad-kpi-pill">KAS</span>
      </div>
      <div class="hg-ad-kpi-val hg-ad-blue">Rp {{ number_format($omzetHariIni, 0, ',', '.') }}</div>
      <div class="hg-ad-kpi-foot">Pendapatan servis &amp; sparepart</div>
    </div>

    <div class="hg-ad-kpi">
      <div class="hg-ad-kpi-top">
        <span class="hg-ad-kpi-lbl">Kendaraan Sedang Diservis</span>
        <span class="hg-ad-kpi-pill">WO</span>
      </div>
      <div class="hg-ad-kpi-val">{{ number_format($woCount, 0, ',', '.') }}</div>
      <div class="hg-ad-kpi-foot">Antrean &amp; unit dikerjakan</div>
    </div>

    <div class="hg-ad-kpi">
      <div class="hg-ad-kpi-top">
        <span class="hg-ad-kpi-lbl">Stok Menipis</span>
        <span class="hg-ad-kpi-pill hg-ad-pill-warn">ALERT</span>
      </div>
      <div class="hg-ad-kpi-val">{{ number_format($lowStockCount, 0, ',', '.') }}</div>
      <div class="hg-ad-kpi-foot">Sparepart di bawah batas minimal</div>
    </div>
  </section>

  {{-- Akses Cepat Operasional Admin --}}
  <section class="hg-ad-card">
    <div class="hg-ad-head">
      <div>
        <h2 class="hg-ad-title">Akses Cepat Operasional Admin</h2>
        <p class="hg-ad-sub">Pintasan langsung ke kasir, work order, stok, dan pencatatan keuangan Hunter Garage.</p>
      </div>
      <span class="hg-ad-badge">Admin Operasional</span>
    </div>

    <div class="hg-ad-quick-grid">
      <a href="{{ url('/admin/kasir') }}" class="hg-ad-quick-btn hg-ad-quick-primary">Buka POS &amp; Kasir</a>
      <a href="{{ (\Illuminate\Support\Facades\Route::has('admin.wo.index') ? route('admin.wo.index') : url('/admin/work-orders')) }}" class="hg-ad-quick-btn">Work Order &amp; Servis</a>
      <a href="{{ url('/admin/spareparts') }}" class="hg-ad-quick-btn">Master Sparepart &amp; HPP</a>
      <a href="{{ url('/admin/audit-stok') }}" class="hg-ad-quick-btn">Audit &amp; Kartu Stok</a>
      <a href="{{ url('/admin/pemasukan') }}" class="hg-ad-quick-btn">Catat Pemasukan</a>
      <a href="{{ url('/admin/laporan') }}" class="hg-ad-quick-btn">Laporan &amp; Export</a>
    </div>
  </section>

  {{-- Tabel Kendaraan Sedang Diservis --}}
  <section class="hg-ad-card">
    <div class="hg-ad-head">
      <div>
        <h2 class="hg-ad-title">Kendaraan Sedang Diservis (Antre / Dikerjakan)</h2>
        <p class="hg-ad-sub">Pantauan unit pelanggan yang sedang diproses mekanik hari ini.</p>
      </div>
      <span class="hg-ad-badge">{{ $woCount }} Unit</span>
    </div>

    <div class="hg-ad-table-box">
      <table class="hg-ad-table">
        <thead>
          <tr>
            <th>No WO</th>
            <th>Plat Nomor</th>
            <th>Kendaraan</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @forelse($woAktifList as $wo)
            <tr>
              <td class="hg-ad-bold">{{ $wo->no_wo ?? $wo->kode_wo ?? ('WO-' . ($wo->id ?? '-')) }}</td>
              <td><span class="hg-ad-chip">{{ $wo->plat_nomor ?? $wo->no_polisi ?? '-' }}</span></td>
              <td class="hg-ad-dim">{{ $wo->kendaraan ?? $wo->nama_kendaraan ?? '-' }}</td>
              <td><span class="hg-ad-chip">{{ strtoupper((string) ($wo->status ?? 'PROSES')) }}</span></td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="hg-ad-empty">Tidak ada kendaraan yang sedang diservis.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

  {{-- Peringatan Stok Menipis --}}
  <section class="hg-ad-card">
    <div class="hg-ad-head">
      <div>
        <h2 class="hg-ad-title">Peringatan Stok Menipis (Low Stock Alert)</h2>
        <p class="hg-ad-sub">Daftar sparepart yang perlu segera dilakukan restock.</p>
      </div>
      <span class="hg-ad-badge">{{ $lowStockCount }} Item</span>
    </div>

    <div class="hg-ad-table-box">
      <table class="hg-ad-table">
        <thead>
          <tr>
            <th>SKU</th>
            <th>Sparepart</th>
            <th>Stok</th>
            <th>Stok Min</th>
            <th>Harga Jual</th>
          </tr>
        </thead>
        <tbody>
          @forelse($lowStockList as $sp)
            <tr>
              <td class="hg-ad-dim">{{ $sp->kode_sku ?? $sp->sku ?? '-' }}</td>
              <td class="hg-ad-bold">{{ $sp->nama_sparepart ?? $sp->nama ?? '-' }}</td>
              <td><span class="hg-ad-chip">{{ (int) ($sp->stok ?? 0) }} {{ $sp->satuan ?? 'pcs' }}</span></td>
              <td class="hg-ad-dim">{{ (int) ($sp->stok_minimal ?? $sp->stok_min ?? 0) }}</td>
              <td class="hg-ad-blue">Rp {{ number_format((float) ($sp->harga_jual ?? 0), 0, ',', '.') }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="hg-ad-empty">Semua stok sparepart dalam kondisi aman.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
</div>

<style>
  .hg-ad-page { display: flex !important; flex-direction: column !important; gap: 22px !important; }
  .hg-ad-kpi-grid { display: grid !important; grid-template-columns: repeat(4, minmax(0, 1fr)) !important; gap: 16px !important; }
  .hg-ad-kpi { background: #ffffff !important; border: 1px solid rgba(37, 99, 235, 0.16) !important; border-radius: 18px !important; padding: 18px 20px !important; box-shadow: 0 10px 24px rgba(30, 58, 138, 0.07) !important; display: flex; flex-direction: column; gap: 8px; }
  .hg-ad-kpi-top { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
  .hg-ad-kpi-lbl { font-size: 12.5px; font-weight: 700; color: #475569; }
  .hg-ad-kpi-pill { padding: 3px 9px; border-radius: 999px; background: #eff6ff; color: #1d4ed8; border: 1px solid rgba(37, 99, 235, 0.22); font-size: 10.5px; font-weight: 800; }
  .hg-ad-pill-warn { background: #dbeafe; color: #1e3a8a; }
  .hg-ad-kpi-val { font-size: 24px; font-weight: 800; color: #0f172a; line-height: 1.2; }
  .hg-ad-kpi-foot { font-size: 12px; color: #64748b; }
  .hg-ad-card { background: #ffffff !important; border: 1px solid rgba(37, 99, 235, 0.16) !important; border-radius: 20px !important; padding: 22px 24px !important; box-shadow: 0 12px 28px rgba(30, 58, 138, 0.08) !important; margin-bottom: 0 !important; }
  .hg-ad-head { display: flex !important; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; padding-bottom: 14px; margin-bottom: 16px; border-bottom: 1px solid rgba(37, 99, 235, 0.14); }
  .hg-ad-title { margin: 0 0 4px 0 !important; padding: 0 !important; border: 0 !important; font-size: 17px !important; font-weight: 800 !important; color: #0f172a !important; }
  .hg-ad-sub { margin: 0 !important; font-size: 13px !important; color: #475569 !important; }
  .hg-ad-badge { display: inline-flex; align-items: center; padding: 5px 13px; border-radius: 999px; background: #eff6ff; color: #1d4ed8; border: 1px solid rgba(37, 99, 235, 0.24); font-size: 12px; font-weight: 800; }
  .hg-ad-quick-grid { display: grid !important; grid-template-columns: repeat(3, minmax(0, 1fr)) !important; gap: 12px !important; }
  .hg-ad-quick-btn { display: flex; align-items: center; justify-content: center; height: 40px; padding: 0 14px; border-radius: 11px; background: #eff6ff; color: #1d4ed8; border: 1px solid rgba(37, 99, 235, 0.24); font-size: 13px; font-weight: 700; text-decoration: none; transition: all 0.15s ease; }
  .hg-ad-quick-btn:hover { background: #dbeafe; transform: translateY(-1px); }
  .hg-ad-quick-primary { background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: #ffffff !important; border: 0; box-shadow: 0 8px 18px rgba(37, 99, 235, 0.24); }
  .hg-ad-table-box { overflow-x: auto; border-radius: 14px; border: 1px solid rgba(37, 99, 235, 0.16); }
  .hg-ad-table { width: 100% !important; margin: 0 !important; border: 0 !important; border-radius: 0 !important; background: #ffffff !important; }
  .hg-ad-chip { display: inline-flex; padding: 3px 10px; border-radius: 999px; background: #dbeafe; color: #1e3a8a; font-size: 11px; font-weight: 800; }
  .hg-ad-bold { font-weight: 700; color: #0f172a; }
  .hg-ad-blue { font-weight: 800; color: #1d4ed8; }
  .hg-ad-dim { color: #475569; }
  .hg-ad-empty { text-align: center; padding: 22px 14px !important; color: #64748b !important; font-size: 13px !important; }
  @media (max-width: 1024px) { .hg-ad-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; } .hg-ad-quick-grid { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; } }
  @media (max-width: 640px) { .hg-ad-kpi-grid, .hg-ad-quick-grid { grid-template-columns: 1fr !important; } }
</style>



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
