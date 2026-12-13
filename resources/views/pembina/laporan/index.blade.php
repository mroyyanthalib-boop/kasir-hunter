@extends('layouts.app')

@section('title', 'Laporan & Export - Hunter Garage')

@section('content')
@php
  $dariTgl = $dari ?? ($dariTanggal ?? ($startDate ?? request('dari_tanggal', request('dari', now()->startOfMonth()->toDateString()))));
  $sampaiTgl = $sampai ?? ($sampaiTanggal ?? ($endDate ?? request('sampai_tanggal', request('sampai', now()->toDateString()))));

  $omzetVal = (float) ($omzet ?? ($omzetPeriode ?? ($totalOmzet ?? 0)));
  $labaKotorVal = (float) ($labaKotor ?? ($grossProfit ?? 0));
  $operasionalVal = (float) ($operasional ?? ($biayaOperasional ?? ($totalPengeluaran ?? 0)));
  $labaBersihVal = isset($labaBersih) ? (float) $labaBersih : ($labaKotorVal - $operasionalVal);

  $fastMovingList = $fastMoving ?? ($barangTerlaris ?? ($topItems ?? collect()));
  $mekanikList = $kinerjaMekanik ?? ($rekapMekanik ?? ($mekaniks ?? collect()));
  $pengeluaranList = $pengeluarans ?? ($expenses ?? collect());

  $queryParams = array_filter([
      'dari_tanggal' => $dariTgl,
      'sampai_tanggal' => $sampaiTgl,
      'dari' => $dariTgl,
      'sampai' => $sampaiTgl,
  ], fn($v) => !is_null($v) && $v !== '');

  $csvLink = url((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'laporan/export-csv') . (!empty($queryParams) ? ('?' . http_build_query($queryParams)) : '');

  $lines = [
      '*LAPORAN KEUANGAN & PERFORMA BENGKEL*',
      '*Bengkel Hunter Garage & Hunter Shop*',
      'Alamat: Jl. Taruna Praja Raya, Banjarbaru Utara',
      'Periode: ' . $dariTgl . ' s/d ' . $sampaiTgl,
      '',
      '*Ringkasan Keuangan:*',
      '• Omzet Periode: Rp ' . number_format($omzetVal, 0, ',', '.'),
      '• Laba Kotor: Rp ' . number_format($labaKotorVal, 0, ',', '.'),
      '• Operasional: Rp ' . number_format($operasionalVal, 0, ',', '.'),
      '• Laba Bersih: Rp ' . number_format($labaBersihVal, 0, ',', '.'),
      '',
      '*Barang Terlaris (Fast Moving):*',
  ];

  if (count($fastMovingList) > 0) {
      foreach ($fastMovingList as $row) {
          $sku = $row->kode_sku ?? ($row->sku ?? '-');
          $nama = $row->nama_sparepart ?? ($row->nama ?? ($row->sparepart ?? '-'));
          $terjual = $row->terjual ?? ($row->total_terjual ?? ($row->qty ?? 0));
          $omzetRow = (float) ($row->omzet ?? ($row->total_omzet ?? ($row->subtotal ?? 0)));
          $lines[] = '• [' . $sku . '] ' . $nama . ' | Terjual: ' . $terjual . ' | Omzet: Rp ' . number_format($omzetRow, 0, ',', '.');
      }
  } else {
      $lines[] = '• Belum ada data penjualan.';
  }

  $lines[] = '';
  $lines[] = '*Rincian Pengeluaran Operasional:*';
  if (count($pengeluaranList) > 0) {
      foreach ($pengeluaranList as $p) {
          $tglP = $p->tanggal ?? '-';
          $katP = $p->kategori ?? ($p->kategori_biaya ?? 'Operasional');
          $nomP = (float) ($p->nominal ?? ($p->jumlah ?? 0));
          $ketP = $p->keterangan ?? ($p->catatan ?? '-');
          $lines[] = '• ' . $tglP . ' | ' . $katP . ' | Rp ' . number_format($nomP, 0, ',', '.') . ' (' . $ketP . ')';
      }
  } else {
      $lines[] = '• Belum ada rincian pengeluaran pada periode ini.';
  }

  $lines[] = '';
  $lines[] = '*Rekap Kinerja & Komisi Mekanik:*';
  if (count($mekanikList) > 0) {
      foreach ($mekanikList as $mk) {
          $namaMk = $mk->nama ?? ($mk->nama_mekanik ?? ($mk->name ?? '-'));
          $spesialis = $mk->spesialisasi ?? ($mk->keahlian ?? '-');
          $servisLunas = $mk->servis_lunas ?? ($mk->jumlah_servis ?? ($mk->total_servis ?? 0));
          $komisi = (float) ($mk->estimasi_komisi ?? ($mk->komisi ?? 0));
          $lines[] = '• ' . $namaMk . ' (' . $spesialis . ') | Servis: ' . $servisLunas . ' | Komisi: Rp ' . number_format($komisi, 0, ',', '.');
      }
  } else {
      $lines[] = '• Belum ada data kinerja mekanik.';
  }

  $waLink = 'https://wa.me/?text=' . rawurlencode(implode("\n", $lines));
@endphp

<div class="hg-lp-page">
  {{-- Kop khusus cetak PDF --}}
  <div class="hg-lp-print-kop">
    <h1>LAPORAN KEUANGAN &amp; PERFORMA BENGKEL</h1>
    <p><strong>Bengkel Hunter Garage &amp; Hunter Shop</strong> &mdash; Jl. Taruna Praja Raya, Banjarbaru Utara</p>
    <p>Periode Laporan: {{ $dariTgl }} s/d {{ $sampaiTgl }}</p>
  </div>

  {{-- Kartu 1: Filter Periode & Export --}}
  <section class="hg-lp-card no-print">
    <div class="hg-lp-head">
      <div>
        <h2 class="hg-lp-title">Laporan &amp; Export Keuangan</h2>
        <p class="hg-lp-sub">Bengkel Hunter Garage &amp; Hunter Shop &bull; Jl. Taruna Praja Raya, Banjarbaru Utara</p>
      </div>
      <span class="hg-lp-badge">{{ $dariTgl }} &rarr; {{ $sampaiTgl }}</span>
    </div>

    <form method="GET" action="{{ url((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'laporan') }}" class="hg-lp-filter-box">
      <div class="hg-lp-toolbar">
        <div class="hg-lp-dates">
          <div class="hg-lp-field">
            <label class="hg-lp-label" for="hgLpDari">Dari Tanggal</label>
            <input type="date" id="hgLpDari" name="dari_tanggal" value="{{ $dariTgl }}" class="hg-lp-control">
          </div>

          <div class="hg-lp-field">
            <label class="hg-lp-label" for="hgLpSampai">Sampai Tanggal</label>
            <input type="date" id="hgLpSampai" name="sampai_tanggal" value="{{ $sampaiTgl }}" class="hg-lp-control">
          </div>
        </div>

        <div class="hg-lp-actions">
          <button type="submit" class="hg-lp-btn-primary">Filter</button>
          <a href="{{ $csvLink }}" class="hg-lp-btn-soft">Export Excel / CSV</a>
          <button type="button" onclick="window.print()" class="hg-lp-btn-soft">Export PDF / Cetak</button>
          <a href="{{ $waLink }}" target="_blank" rel="noopener" class="hg-lp-btn-wa">Export WA</a>
        </div>
      </div>
    </form>
  </section>

  {{-- Kartu 2: Ringkasan 4 Metrik Utama --}}
  <section class="hg-lp-metrics-grid">
    <div class="hg-lp-metric-card">
      <div class="hg-lp-metric-top">
        <span class="hg-lp-metric-label">Omzet Periode</span>
        <span class="hg-lp-metric-tag">Omzet</span>
      </div>
      <div class="hg-lp-metric-val">Rp {{ number_format($omzetVal, 0, ',', '.') }}</div>
      <p class="hg-lp-metric-note">Total transaksi servis &amp; sparepart</p>
    </div>

    <div class="hg-lp-metric-card">
      <div class="hg-lp-metric-top">
        <span class="hg-lp-metric-label">Laba Kotor</span>
        <span class="hg-lp-metric-tag">Gross</span>
      </div>
      <div class="hg-lp-metric-val">Rp {{ number_format($labaKotorVal, 0, ',', '.') }}</div>
      <p class="hg-lp-metric-note">Pendapatan dikurangi HPP barang</p>
    </div>

    <div class="hg-lp-metric-card">
      <div class="hg-lp-metric-top">
        <span class="hg-lp-metric-label">Operasional</span>
        <span class="hg-lp-metric-tag">Biaya</span>
      </div>
      <div class="hg-lp-metric-val">Rp {{ number_format($operasionalVal, 0, ',', '.') }}</div>
      <p class="hg-lp-metric-note">Akumulasi pengeluaran periode</p>
    </div>

    <div class="hg-lp-metric-card is-highlight">
      <div class="hg-lp-metric-top">
        <span class="hg-lp-metric-label">Laba Bersih</span>
        <span class="hg-lp-metric-tag is-solid">Netto</span>
      </div>
      <div class="hg-lp-metric-val is-primary">Rp {{ number_format($labaBersihVal, 0, ',', '.') }}</div>
      <p class="hg-lp-metric-note">Laba kotor dikurangi operasional</p>
    </div>
  </section>

  {{-- Kartu 3: Barang Terlaris (Fast Moving) --}}
  <section class="hg-lp-card">
    <div class="hg-lp-head">
      <div>
        <h2 class="hg-lp-title">Barang Terlaris (Fast Moving)</h2>
        <p class="hg-lp-sub">Sparepart dengan perputaran penjualan tertinggi pada rentang tanggal terpilih.</p>
      </div>
      <span class="hg-lp-badge">{{ count($fastMovingList) }} Item</span>
    </div>

    <div class="hg-lp-table-box">
      <table class="hg-lp-table">
        <thead>
          <tr>
            <th>SKU</th>
            <th>Sparepart</th>
            <th>Terjual</th>
            <th>Omzet</th>
          </tr>
        </thead>
        <tbody>
          @forelse($fastMovingList as $row)
            @php
              $sku = $row->kode_sku ?? ($row->sku ?? '-');
              $nama = $row->nama_sparepart ?? ($row->nama ?? ($row->sparepart ?? '-'));
              $terjual = $row->terjual ?? ($row->total_terjual ?? ($row->qty ?? 0));
              $omzetRow = (float) ($row->omzet ?? ($row->total_omzet ?? ($row->subtotal ?? 0)));
            @endphp
            <tr>
              <td class="hg-lp-dim">{{ $sku }}</td>
              <td class="hg-lp-bold">{{ $nama }}</td>
              <td><span class="hg-lp-chip">{{ $terjual }}</span></td>
              <td class="hg-lp-accent">Rp {{ number_format($omzetRow, 0, ',', '.') }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="hg-lp-empty">Belum ada data penjualan.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

  {{-- Kartu 4: Rekap Kinerja & Komisi Mekanik --}}
  <section class="hg-lp-card">
    <div class="hg-lp-head">
      <div>
        <h2 class="hg-lp-title">Rekap Kinerja &amp; Komisi Mekanik</h2>
        <p class="hg-lp-sub">Ringkasan jumlah servis lunas dan estimasi komisi per mekanik.</p>
      </div>
      <span class="hg-lp-badge">{{ count($mekanikList) }} Mekanik</span>
    </div>

    <div class="hg-lp-table-box">
      <table class="hg-lp-table">
        <thead>
          <tr>
            <th>Mekanik</th>
            <th>Spesialisasi</th>
            <th>Servis Lunas</th>
            <th>Estimasi Komisi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($mekanikList as $mk)
            @php
              $namaMk = $mk->nama ?? ($mk->nama_mekanik ?? ($mk->name ?? '-'));
              $spesialis = $mk->spesialisasi ?? ($mk->keahlian ?? '-');
              $servisLunas = $mk->servis_lunas ?? ($mk->jumlah_servis ?? ($mk->total_servis ?? 0));
              $komisi = (float) ($mk->estimasi_komisi ?? ($mk->komisi ?? 0));
            @endphp
            <tr>
              <td class="hg-lp-bold">{{ $namaMk }}</td>
              <td class="hg-lp-dim">{{ $spesialis }}</td>
              <td><span class="hg-lp-chip">{{ $servisLunas }}</span></td>
              <td class="hg-lp-accent">Rp {{ number_format($komisi, 0, ',', '.') }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="hg-lp-empty">Belum ada data kinerja mekanik.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
</div>

<style>
  .hg-lp-page {
    display: flex !important;
    flex-direction: column !important;
    gap: 24px !important;
  }

  .hg-lp-print-kop {
    display: none;
  }

  .hg-lp-card {
    background: #ffffff !important;
    border: 1px solid rgba(37, 99, 235, 0.16) !important;
    border-radius: 20px !important;
    padding: 24px 26px !important;
    box-shadow: 0 12px 28px rgba(30, 58, 138, 0.08) !important;
    margin-bottom: 0 !important;
  }

  .hg-lp-head {
    display: flex !important;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding-bottom: 15px;
    margin-bottom: 18px;
    border-bottom: 1px solid rgba(37, 99, 235, 0.14);
  }

  .hg-lp-title {
    margin: 0 0 4px 0 !important;
    padding: 0 !important;
    border: 0 !important;
    font-size: 18px !important;
    font-weight: 800 !important;
    color: #0f172a !important;
  }

  .hg-lp-sub {
    margin: 0 !important;
    font-size: 13px !important;
    color: #475569 !important;
  }

  .hg-lp-badge {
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

  form.hg-lp-filter-box {
    display: block !important;
    float: none !important;
    width: 100% !important;
    max-width: 100% !important;
    margin: 0 !important;
    padding: 16px 18px !important;
    border-radius: 16px !important;
    background: linear-gradient(135deg, #eff6ff 0%, #f8faff 100%) !important;
    border: 1px solid rgba(37, 99, 235, 0.16) !important;
    box-sizing: border-box !important;
  }

  .hg-lp-toolbar {
    display: flex !important;
    flex-direction: row !important;
    flex-wrap: wrap !important;
    align-items: flex-end !important;
    justify-content: flex-start !important;
    gap: 14px 16px !important;
    width: 100% !important;
  }

  .hg-lp-dates {
    display: flex !important;
    flex-direction: row !important;
    flex-wrap: wrap !important;
    align-items: flex-end !important;
    justify-content: flex-start !important;
    gap: 14px !important;
    margin-left: 0 !important;
    margin-right: 0 !important;
  }

  .hg-lp-dates .hg-lp-field {
    display: flex !important;
    flex-direction: column !important;
    gap: 6px !important;
    width: 185px !important;
    min-width: 165px !important;
    flex: 0 0 185px !important;
    margin-left: 0 !important;
  }

  .hg-lp-label {
    display: block !important;
    margin: 0 !important;
    font-size: 12.5px !important;
    font-weight: 700 !important;
    color: #1e3a8a !important;
  }

  .hg-lp-control {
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

  .hg-lp-control:focus {
    outline: none !important;
    border-color: #2563eb !important;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.16) !important;
  }

  .hg-lp-toolbar .hg-lp-actions {
    display: flex !important;
    flex-direction: row !important;
    flex-wrap: wrap !important;
    align-items: center !important;
    justify-content: flex-start !important;
    gap: 10px !important;
    margin-left: 0 !important;
    margin-right: auto !important;
  }

  .hg-lp-btn-primary,
  .hg-lp-btn-soft,
  .hg-lp-btn-wa {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    height: 38px !important;
    padding: 0 15px !important;
    border-radius: 10px !important;
    font-size: 12.5px !important;
    font-weight: 700 !important;
    text-decoration: none !important;
    cursor: pointer;
    transition: transform 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
  }

  .hg-lp-btn-primary {
    border: 0 !important;
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important;
    color: #ffffff !important;
    box-shadow: 0 8px 18px rgba(37, 99, 235, 0.24) !important;
  }

  .hg-lp-btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 11px 22px rgba(37, 99, 235, 0.32) !important;
  }

  .hg-lp-btn-soft {
    border: 1px solid rgba(37, 99, 235, 0.24) !important;
    background: #ffffff !important;
    color: #1d4ed8 !important;
  }

  .hg-lp-btn-soft:hover {
    background: #eff6ff !important;
  }

  .hg-lp-btn-wa {
    border: 0 !important;
    background: #0284c7 !important;
    color: #ffffff !important;
    box-shadow: 0 8px 16px rgba(2, 132, 199, 0.22) !important;
  }

  .hg-lp-btn-wa:hover {
    background: #0369a1 !important;
    transform: translateY(-1px);
  }

  .hg-lp-metrics-grid {
    display: grid !important;
    grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
    gap: 16px !important;
  }

  .hg-lp-metric-card {
    background: #ffffff !important;
    border: 1px solid rgba(37, 99, 235, 0.16) !important;
    border-radius: 18px !important;
    padding: 18px 20px !important;
    box-shadow: 0 10px 24px rgba(30, 58, 138, 0.07) !important;
    display: flex;
    flex-direction: column;
    gap: 8px;
  }

  .hg-lp-metric-card.is-highlight {
    background: linear-gradient(145deg, #eff6ff 0%, #ffffff 100%) !important;
    border-color: rgba(37, 99, 235, 0.32) !important;
  }

  .hg-lp-metric-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
  }

  .hg-lp-metric-label {
    font-size: 12.5px;
    font-weight: 700;
    color: #475569;
  }

  .hg-lp-metric-tag {
    padding: 2px 8px;
    border-radius: 999px;
    background: #eff6ff;
    color: #2563eb;
    font-size: 10.5px;
    font-weight: 800;
  }

  .hg-lp-metric-tag.is-solid {
    background: #2563eb;
    color: #ffffff;
  }

  .hg-lp-metric-val {
    font-size: 20px;
    font-weight: 800;
    color: #0f172a;
    letter-spacing: -0.01em;
  }

  .hg-lp-metric-val.is-primary {
    color: #1d4ed8;
  }

  .hg-lp-metric-note {
    margin: 0 !important;
    font-size: 11.5px !important;
    color: #64748b !important;
  }

  .hg-lp-table-box {
    overflow-x: auto;
    border-radius: 14px;
    border: 1px solid rgba(37, 99, 235, 0.16);
  }

  .hg-lp-table {
    width: 100% !important;
    margin: 0 !important;
    border: 0 !important;
    border-radius: 0 !important;
    background: #ffffff !important;
  }

  .hg-lp-chip {
    display: inline-flex;
    padding: 3px 9px;
    border-radius: 7px;
    background: #dbeafe;
    color: #1e3a8a;
    font-size: 11px;
    font-weight: 800;
  }

  .hg-lp-bold { font-weight: 700; color: #0f172a; }
  .hg-lp-accent { font-weight: 800; color: #1d4ed8; }
  .hg-lp-dim { color: #475569; }
  .hg-lp-empty { text-align: center; padding: 24px 14px !important; color: #64748b !important; font-size: 13px !important; }

  @media (max-width: 1100px) {
    .hg-lp-metrics-grid { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
  }

  @media (max-width: 680px) {
    .hg-lp-metrics-grid { grid-template-columns: 1fr !important; }
    .hg-lp-dates { width: 100% !important; }
    .hg-lp-dates .hg-lp-field { width: 100% !important; flex: 1 1 100% !important; }
    .hg-lp-toolbar .hg-lp-actions { width: 100% !important; }
  }

  @media print {
    .no-print, aside, nav, header, .sidebar { display: none !important; }
    .hg-lp-print-kop { display: block !important; margin-bottom: 16px; }
    .hg-lp-card, .hg-lp-metric-card { box-shadow: none !important; border: 1px solid #cbd5e1 !important; }
  }
</style>













{{-- HG_PEMBINA_LAPORAN_ALL_LOGS --}}
@php
    $isPembina = auth()->check() && strtolower(auth()->user()->role ?? '') === 'pembina';

    $hariIndo = [
        'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu',
    ];
    $bulanIndo = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $formatWaktuLengkap = function ($rawTs) use ($hariIndo, $bulanIndo) {
        if (!$rawTs) return ['hari_tgl' => '-', 'jam' => '-'];
        $dt = \Carbon\Carbon::parse($rawTs)->timezone('Asia/Makassar');
        $hari = $hariIndo[$dt->format('l')] ?? $dt->format('l');
        $tgl  = $dt->format('d') . ' ' . ($bulanIndo[(int) $dt->format('n')] ?? $dt->format('F')) . ' ' . $dt->format('Y');
        $jam  = 'Pukul ' . $dt->format('H:i:s') . ' WITA';
        return ['hari_tgl' => "{$hari}, {$tgl}", 'jam' => $jam];
    };

    $laporanAdminList = \Illuminate\Support\Facades\Schema::hasTable('laporan_admins')
        ? \Illuminate\Support\Facades\DB::table('laporan_admins')->orderByDesc('id')->limit(30)->get()
        : collect();
@endphp

@if(session('success'))
  <div style="background:#ecfdf5;border:1px solid #6ee7b7;color:#065f46;padding:13px 18px;border-radius:14px;font-size:13.5px;font-weight:700;margin-top:18px;">
    {{ session('success') }}
  </div>
@endif

@if(!$isPembina)
  {{-- TAMPILAN KHUSUS ADMIN: HANYA FORM KIRIM LAPORAN KE PEMBINA & RIWAYAT LAPORAN YANG DIKIRIM --}}
  <div style="background:#ffffff;border:1px solid rgba(37,99,235,0.16);border-radius:20px;padding:22px 24px;box-shadow:0 12px 28px rgba(30,58,138,0.08);margin-top:22px;">
    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;padding-bottom:14px;margin-bottom:16px;border-bottom:1px solid rgba(37,99,235,0.14);">
      <div>
        <h3 style="margin:0 0 4px 0;font-size:17px;font-weight:800;color:#0f172a;">Kirim Laporan Operasional ke Pembina</h3>
        <p style="margin:0;font-size:12.5px;color:#475569;">Sampaikan rekap tutup kasir harian, kendala bengkel, kebutuhan stok mendesak, atau catatan penting langsung ke Pembina.</p>
      </div>
      <span style="display:inline-flex;align-items:center;padding:5px 13px;border-radius:999px;background:#eff6ff;color:#1d4ed8;border:1px solid rgba(37,99,235,0.24);font-size:12px;font-weight:800;">
        Pelaporan Admin → Pembina
      </span>
    </div>

    <style>
  #hgAdminSendLaporanForm {
    display: block !important;
    width: 100% !important;
    max-width: 100% !important;
    box-sizing: border-box !important;
  }
  #hgAdminSendLaporanForm .hg-lap-row {
    display: grid !important;
    grid-template-columns: 260px 1fr !important;
    gap: 14px !important;
    width: 100% !important;
    margin-bottom: 14px !important;
  }
  @media (max-width: 768px) {
    #hgAdminSendLaporanForm .hg-lap-row {
      grid-template-columns: 1fr !important;
    }
  }
  #hgAdminSendLaporanForm .hg-lap-field {
    display: block !important;
    width: 100% !important;
    margin-bottom: 14px !important;
  }
  #hgAdminSendLaporanForm label {
    display: block !important;
    width: 100% !important;
    font-size: 12.5px !important;
    font-weight: 700 !important;
    color: #1e3a8a !important;
    margin-bottom: 6px !important;
  }
  #hgAdminSendLaporanForm select,
  #hgAdminSendLaporanForm input[type="text"] {
    display: block !important;
    width: 100% !important;
    max-width: 100% !important;
    height: 42px !important;
    padding: 8px 13px !important;
    border-radius: 11px !important;
    border: 1px solid #bfdbfe !important;
    background: #ffffff !important;
    color: #0f172a !important;
    font-size: 13.5px !important;
    box-sizing: border-box !important;
  }
  #hgAdminSendLaporanForm textarea {
    display: block !important;
    width: 100% !important;
    max-width: 100% !important;
    min-height: 115px !important;
    padding: 11px 14px !important;
    border-radius: 11px !important;
    border: 1px solid #bfdbfe !important;
    background: #ffffff !important;
    color: #0f172a !important;
    font-size: 13.5px !important;
    line-height: 1.55 !important;
    resize: vertical !important;
    box-sizing: border-box !important;
  }
  #hgAdminSendLaporanForm .hg-lap-actions {
    display: flex !important;
    justify-content: flex-end !important;
    width: 100% !important;
    margin-top: 4px !important;
  }
</style>

<form id="hgAdminSendLaporanForm" action="{{ url('/admin/laporan/kirim') }}" method="POST">
  @csrf
<input type="hidden" name="harga_modal" value="0">
  <div class="hg-lap-row">
    <div>
      <label for="hg_lap_kategori">Kategori Laporan *</label>
      <select id="hg_lap_kategori" name="kategori" required>
        <option value="Laporan Operasional Harian">Laporan Operasional Harian</option>
        <option value="Rekap Tutup Kasir">Rekap Tutup Kasir</option>
        <option value="Permintaan Restock Sparepart">Permintaan Restock Sparepart</option>
        <option value="Kendala Servis / Bengkel">Kendala Servis / Bengkel</option>
      </select>
    </div>
    <div>
      <label for="hg_lap_judul">Judul Laporan *</label>
      <input id="hg_lap_judul" type="text" name="judul" required placeholder="Contoh: Rekap Tutup Kasir Sabtu & Permintaan Stok Kampas Rem">
    </div>
  </div>

  <div class="hg-lap-field">
    <label for="hg_lap_isi">Isi / Rincian Laporan *</label>
    <textarea id="hg_lap_isi" name="isi_laporan" rows="4" required placeholder="Tuliskan detail laporan operasional, kondisi kas, antrean servis, atau hal yang perlu diketahui Pembina..."></textarea>
  </div>

  <div class="hg-lap-actions">
    <button type="submit" style="height:42px;padding:0 24px;border-radius:11px;border:0;background:linear-gradient(135deg,#3b82f6,#2563eb);color:#ffffff;font-weight:800;font-size:13.5px;cursor:pointer;box-shadow:0 8px 18px rgba(37,99,235,0.25);">
      Kirim Laporan ke Pembina
    </button>
  </div>
</form>
  </div>

  {{-- RIWAYAT LAPORAN YANG SUDAH DIKIRIM ADMIN --}}
  <div style="background:#ffffff;border:1px solid rgba(37,99,235,0.16);border-radius:20px;padding:22px 24px;box-shadow:0 12px 28px rgba(30,58,138,0.08);margin-top:22px;">
    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;padding-bottom:14px;margin-bottom:16px;border-bottom:1px solid rgba(37,99,235,0.14);">
      <div>
        <h3 style="margin:0 0 4px 0;font-size:17px;font-weight:800;color:#0f172a;">Riwayat Laporan Terkirim ke Pembina</h3>
        <p style="margin:0;font-size:12.5px;color:#475569;">Daftar laporan operasional yang sudah Anda kirimkan kepada Pembina.</p>
      </div>
      <span style="display:inline-flex;align-items:center;padding:5px 13px;border-radius:999px;background:#ecfdf5;color:#047857;border:1px solid #a7f3d0;font-size:12px;font-weight:800;">
        {{ $laporanAdminList->count() }} Laporan Terkirim
      </span>
    </div>
    <div style="overflow-x:auto;border-radius:14px;border:1px solid rgba(37,99,235,0.16);">
      <table style="width:100%;border-collapse:collapse;">
        <thead>
          <tr style="background:#eff6ff;color:#1e3a8a;font-size:11.5px;font-weight:800;text-transform:uppercase;text-align:left;">
            <th style="padding:11px 14px;">Waktu Kirim</th>
            <th style="padding:11px 14px;">Kategori</th>
            <th style="padding:11px 14px;">Judul &amp; Isi Laporan</th>
            <th style="padding:11px 14px;">Status</th>
          </tr>
        </thead>
        <tbody>
          @forelse($laporanAdminList as $la)
            @php $wl = $formatWaktuLengkap($la->created_at ?? null); @endphp
            <tr style="border-bottom:1px solid rgba(37,99,235,0.10);font-size:13px;color:#0f172a;">
              <td style="padding:11px 14px;min-width:185px;">
                <div style="font-weight:700;color:#1e3a8a;">{{ $wl['hari_tgl'] }}</div>
                <div style="font-size:11.5px;color:#64748b;">{{ $wl['jam'] }}</div>
              </td>
              <td style="padding:11px 14px;"><span style="background:#eff6ff;color:#1d4ed8;padding:4px 10px;border-radius:999px;font-size:11px;font-weight:800;">{{ $la->kategori }}</span></td>
              <td style="padding:11px 14px;">
                <strong>{{ $la->judul }}</strong>
                <div style="font-size:12.5px;color:#334155;margin-top:3px;white-space:pre-line;">{{ $la->isi_laporan }}</div>
              </td>
              <td style="padding:11px 14px;"><span style="background:#ecfdf5;color:#047857;padding:4px 10px;border-radius:999px;font-size:11px;font-weight:800;">TERKIRIM KE PEMBINA</span></td>
            </tr>
          @empty
            <tr><td colspan="4" style="text-align:center;color:#64748b;padding:18px;">Belum ada laporan yang dikirim ke Pembina.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@else
  {{-- TAMPILAN EKSKLUSIF PEMBINA: LAPORAN MASUK DARI ADMIN + SELURUH LOG PENGAWASAN & AUDIT --}}
  @php
      $usersMap = \Illuminate\Support\Facades\Schema::hasTable('users')
          ? \Illuminate\Support\Facades\DB::table('users')->pluck('name', 'id')->toArray()
          : [];
      $defaultAdminName = collect($usersMap)->first(fn($n) => stripos($n, 'admin') !== false) ?? 'Admin Hunter Garage';

      $trxFeed = collect();
      foreach (['transaksis', 'transactions', 'penjualans'] as $tbl) {
          if (\Illuminate\Support\Facades\Schema::hasTable($tbl)) {
              $trxFeed = \Illuminate\Support\Facades\DB::table($tbl)->orderByDesc('id')->limit(30)->get();
              break;
          }
      }

      $woFeed = collect();
      if (\Illuminate\Support\Facades\Schema::hasTable('work_orders')) {
          $woQuery = \Illuminate\Support\Facades\DB::table('work_orders');
          $selects = ['work_orders.*'];
          if (\Illuminate\Support\Facades\Schema::hasTable('mekaniks')) {
              $woQuery->leftJoin('mekaniks', 'work_orders.mekanik_id', '=', 'mekaniks.id');
              $selects[] = \Illuminate\Support\Facades\DB::raw('COALESCE(mekaniks.nama, "-") as nama_mekanik');
          }
          if (\Illuminate\Support\Facades\Schema::hasTable('pelanggans')) {
              $woQuery->leftJoin('pelanggans', 'work_orders.pelanggan_id', '=', 'pelanggans.id');
              $selects[] = \Illuminate\Support\Facades\DB::raw('COALESCE(pelanggans.nama, "Umum") as nama_pelanggan');
          }
          $woFeed = $woQuery->select($selects)->orderByDesc('work_orders.id')->limit(30)->get();
      }

      $jasaAudits = \Illuminate\Support\Facades\Schema::hasTable('audit_tarif_jasas')
          ? \Illuminate\Support\Facades\DB::table('audit_tarif_jasas')->orderByDesc('id')->limit(30)->get()
          : collect();

      $spAudits = \Illuminate\Support\Facades\Schema::hasTable('audit_spareparts')
          ? \Illuminate\Support\Facades\DB::table('audit_spareparts')->orderByDesc('id')->limit(30)->get()
          : collect();
  @endphp

  {{-- KOTAK LAPORAN YANG DIKIRIM LANGSUNG OLEH ADMIN --}}
  <div style="background:#ffffff;border:1px solid rgba(37,99,235,0.16);border-radius:20px;padding:22px 24px;box-shadow:0 12px 28px rgba(30,58,138,0.08);margin-top:22px;">
    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;padding-bottom:14px;margin-bottom:16px;border-bottom:1px solid rgba(37,99,235,0.14);">
      <div>
        <h3 style="margin:0 0 4px 0;font-size:17px;font-weight:800;color:#0f172a;">Laporan Operasional Masuk dari Admin</h3>
        <p style="margin:0;font-size:12.5px;color:#475569;">Laporan harian, tutup kasir, dan kendala bengkel yang dikirim langsung oleh Admin.</p>
      </div>
      <span style="display:inline-flex;align-items:center;padding:5px 13px;border-radius:999px;background:#eff6ff;color:#1d4ed8;border:1px solid rgba(37,99,235,0.24);font-size:12px;font-weight:800;">
        {{ $laporanAdminList->count() }} Laporan Masuk
      </span>
    </div>
    <div style="overflow-x:auto;border-radius:14px;border:1px solid rgba(37,99,235,0.16);">
      <table style="width:100%;border-collapse:collapse;">
        <thead>
          <tr style="background:#eff6ff;color:#1e3a8a;font-size:11.5px;font-weight:800;text-transform:uppercase;text-align:left;">
            <th style="padding:11px 14px;">Waktu Laporan</th>
            <th style="padding:11px 14px;">Admin Pelapor</th>
            <th style="padding:11px 14px;">Kategori</th>
            <th style="padding:11px 14px;">Judul &amp; Isi Laporan</th>
            <th style="padding:11px 14px;">Aksi Pembina</th>
          </tr>
        </thead>
        <tbody>
          @forelse($laporanAdminList as $la)
            @php $wl = $formatWaktuLengkap($la->created_at ?? null); @endphp
            <tr style="border-bottom:1px solid rgba(37,99,235,0.10);font-size:13px;color:#0f172a;">
              <td style="padding:11px 14px;min-width:185px;">
                <div style="font-weight:700;color:#1e3a8a;">{{ $wl['hari_tgl'] }}</div>
                <div style="font-size:11.5px;color:#64748b;">{{ $wl['jam'] }}</div>
              </td>
              <td style="padding:11px 14px;"><strong>{{ $la->admin_name }}</strong></td>
              <td style="padding:11px 14px;"><span style="background:#eff6ff;color:#1d4ed8;padding:4px 10px;border-radius:999px;font-size:11px;font-weight:800;">{{ $la->kategori }}</span></td>
              <td style="padding:11px 14px;">
                <strong>{{ $la->judul }}</strong>
                <div style="font-size:12.5px;color:#334155;margin-top:3px;white-space:pre-line;">{{ $la->isi_laporan }}</div>
              </td>
              <td style="padding:11px 14px;">
                <form action="{{ url('/pembina/laporan-crud/laporan-admin/' . $la->id . '/delete') }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus laporan dari Admin ini?')">
                  @csrf
<input type="hidden" name="harga_modal" value="0">
                  <button type="submit" style="padding:5px 11px;border-radius:8px;border:1px solid #fecaca;background:#fef2f2;color:#b91c1c;font-size:12px;font-weight:700;cursor:pointer;">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" style="text-align:center;color:#64748b;padding:18px;">Belum ada laporan tertulis yang dikirim oleh Admin.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{-- TABEL LOG TRANSAKSI & OPERASIONAL ADMIN --}}
  <div style="background:#ffffff;border:1px solid rgba(37,99,235,0.16);border-radius:20px;padding:22px 24px;box-shadow:0 12px 28px rgba(30,58,138,0.08);margin-top:22px;">
    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;padding-bottom:14px;margin-bottom:16px;border-bottom:1px solid rgba(37,99,235,0.14);">
      <div>
        <h3 style="margin:0 0 4px 0;font-size:17px;font-weight:800;color:#0f172a;">Log Input Transaksi &amp; Operasional Admin</h3>
        <p style="margin:0;font-size:12.5px;color:#475569;">Jejak lengkap penginputan produk sparepart, jasa servis, dan arus kas beserta nama admin, hari, tanggal, tahun, dan jam input.</p>
      </div>
      <span style="display:inline-flex;align-items:center;padding:5px 13px;border-radius:999px;background:#eff6ff;color:#1d4ed8;border:1px solid rgba(37,99,235,0.24);font-size:12px;font-weight:800;">
        {{ $trxFeed->count() }} Aktivitas Tercatat
      </span>
    </div>
    <div style="overflow-x:auto;border-radius:14px;border:1px solid rgba(37,99,235,0.16);">
      <table style="width:100%;border-collapse:collapse;">
        <thead>
          <tr style="background:#eff6ff;color:#1e3a8a;font-size:11.5px;font-weight:800;text-transform:uppercase;text-align:left;">
            <th style="padding:11px 14px;">Kode &amp; Waktu Input Lengkap</th>
            <th style="padding:11px 14px;">Admin Penginput</th>
            <th style="padding:11px 14px;">Pelanggan / Unit</th>
            <th style="padding:11px 14px;">Rincian Produk &amp; Jasa</th>
            <th style="padding:11px 14px;">Metode</th>
            <th style="padding:11px 14px;">Total Nominal</th>
            <th style="padding:11px 14px;">Aksi Pembina</th>
          </tr>
        </thead>
        <tbody>
          @forelse($trxFeed as $fr)
            @php
              $kode = $fr->no_invoice ?? $fr->kode_transaksi ?? ('TRX-' . $fr->id);
              $w = $formatWaktuLengkap($fr->created_at ?? null);
              $uid = $fr->user_id ?? $fr->kasir_id ?? $fr->admin_id ?? $fr->created_by ?? null;
              $adminName = ($uid && isset($usersMap[$uid])) ? $usersMap[$uid] : ($fr->nama_kasir ?? $fr->nama_admin ?? $fr->petugas ?? $defaultAdminName);
              $plg = $fr->nama_pelanggan ?? $fr->plat_nomor ?? 'Umum';
              $mtdRaw = $fr->metode_pembayaran ?? $fr->metode ?? 'tunai';
              $mtd = strtoupper($mtdRaw);
              $nom = (int) ($fr->total_harga ?? $fr->total_bayar ?? $fr->total ?? 0);
              $detailStr = $fr->catatan ?? $fr->keterangan ?? 'Tercatat otomatis dari input operasional Admin';
            @endphp
            <tr style="border-bottom:1px solid rgba(37,99,235,0.10);font-size:13px;color:#0f172a;">
              <td style="padding:11px 14px;min-width:185px;">
                <strong>{{ $kode }}</strong>
                <div style="font-size:12px;color:#1e3a8a;font-weight:700;margin-top:2px;">{{ $w['hari_tgl'] }}</div>
                <div style="font-size:11.5px;color:#64748b;">{{ $w['jam'] }}</div>
              </td>
              <td style="padding:11px 14px;">
                <div style="font-weight:700;">{{ $adminName }}</div>
                <span style="display:inline-block;margin-top:2px;background:#f1f5f9;color:#475569;padding:2px 8px;border-radius:999px;font-size:10.5px;font-weight:700;">ADMIN</span>
              </td>
              <td style="padding:11px 14px;">{{ $plg }}</td>
              <td style="padding:11px 14px;color:#334155;">{{ $detailStr }}</td>
              <td style="padding:11px 14px;"><span style="background:#eff6ff;color:#1d4ed8;padding:3px 9px;border-radius:999px;font-size:11px;font-weight:800;">{{ $mtd }}</span></td>
              <td style="padding:11px 14px;white-space:nowrap;"><strong style="color:#047857;">+ Rp {{ number_format($nom, 0, ',', '.') }}</strong></td>
              <td style="padding:11px 14px;white-space:nowrap;">
                <button type="button" data-type="transaksi" data-id="{{ $fr->id }}" data-payload="{{ json_encode(['kode' => $kode, 'metode' => strtolower($mtdRaw), 'nominal' => $nom, 'catatan' => $detailStr]) }}" onclick="openLapEditFromBtn(this)" style="padding:5px 11px;border-radius:8px;border:1px solid #bfdbfe;background:#eff6ff;color:#1d4ed8;font-size:12px;font-weight:700;cursor:pointer;margin-right:4px;">Edit</button>
                <form action="{{ url('/pembina/laporan-crud/transaksi/' . $fr->id . '/delete') }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus log transaksi {{ $kode }} ini?')">
                  @csrf
<input type="hidden" name="harga_modal" value="0">
                  <button type="submit" style="padding:5px 11px;border-radius:8px;border:1px solid #fecaca;background:#fef2f2;color:#b91c1c;font-size:12px;font-weight:700;cursor:pointer;">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" style="text-align:center;color:#64748b;padding:18px;">Belum ada aktivitas input operasional dari Admin.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{-- TABEL LOG WORK ORDER --}}
  <div style="background:#ffffff;border:1px solid rgba(37,99,235,0.16);border-radius:20px;padding:22px 24px;box-shadow:0 12px 28px rgba(30,58,138,0.08);margin-top:22px;">
    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;padding-bottom:14px;margin-bottom:16px;border-bottom:1px solid rgba(37,99,235,0.14);">
      <div>
        <h3 style="margin:0 0 4px 0;font-size:17px;font-weight:800;color:#0f172a;">Log Work Order &amp; Servis Kendaraan (Input Admin)</h3>
        <p style="margin:0;font-size:12.5px;color:#475569;">Riwayat kendaraan masuk servis lengkap dengan admin pencatat, hari, tanggal, tahun, jam masuk, mekanik, dan progres pengerjaan.</p>
      </div>
      <span style="display:inline-flex;align-items:center;padding:5px 13px;border-radius:999px;background:#eff6ff;color:#1d4ed8;border:1px solid rgba(37,99,235,0.24);font-size:12px;font-weight:800;">
        {{ $woFeed->count() }} Work Order
      </span>
    </div>
    <div style="overflow-x:auto;border-radius:14px;border:1px solid rgba(37,99,235,0.16);">
      <table style="width:100%;border-collapse:collapse;">
        <thead>
          <tr style="background:#eff6ff;color:#1e3a8a;font-size:11.5px;font-weight:800;text-transform:uppercase;text-align:left;">
            <th style="padding:11px 14px;">No WO &amp; Waktu Dicatat</th>
            <th style="padding:11px 14px;">Admin Penginput</th>
            <th style="padding:11px 14px;">Plat &amp; Kendaraan</th>
            <th style="padding:11px 14px;">Pelanggan &amp; Mekanik</th>
            <th style="padding:11px 14px;">Keluhan Servis</th>
            <th style="padding:11px 14px;">Status</th>
            <th style="padding:11px 14px;">Aksi Pembina</th>
          </tr>
        </thead>
        <tbody>
          @forelse($woFeed as $wf)
            @php
              $noWo = $wf->kode_wo ?? $wf->no_wo ?? ('WO-' . $wf->id);
              $wWo = $formatWaktuLengkap($wf->created_at ?? null);
              $woUid = $wf->user_id ?? $wf->admin_id ?? $wf->created_by ?? null;
              $woAdminName = ($woUid && isset($usersMap[$woUid])) ? $usersMap[$woUid] : $defaultAdminName;
              $plat = $wf->plat_nomor ?? $wf->no_polisi ?? '-';
              $motor = $wf->jenis_kendaraan ?? $wf->kendaraan ?? '-';
              $keluhan = $wf->keluhan ?? '-';
              $stRaw = $wf->status ?? 'Antre';
              $st = strtoupper($stRaw);
              $stBg = ($st === 'SELESAI' || $st === 'LUNAS') ? '#ecfdf5' : ($st === 'PROSES' ? '#fef3c7' : '#eff6ff');
              $stColor = ($st === 'SELESAI' || $st === 'LUNAS') ? '#047857' : ($st === 'PROSES' ? '#b45309' : '#1d4ed8');
            @endphp
            <tr style="border-bottom:1px solid rgba(37,99,235,0.10);font-size:13px;color:#0f172a;">
              <td style="padding:11px 14px;min-width:185px;">
                <strong>{{ $noWo }}</strong>
                <div style="font-size:12px;color:#1e3a8a;font-weight:700;margin-top:2px;">{{ $wWo['hari_tgl'] }}</div>
                <div style="font-size:11.5px;color:#64748b;">{{ $wWo['jam'] }}</div>
              </td>
              <td style="padding:11px 14px;">
                <div style="font-weight:700;">{{ $woAdminName }}</div>
                <span style="display:inline-block;margin-top:2px;background:#f1f5f9;color:#475569;padding:2px 8px;border-radius:999px;font-size:10.5px;font-weight:700;">ADMIN</span>
              </td>
              <td style="padding:11px 14px;"><strong>{{ $plat }}</strong><div style="font-size:12px;color:#475569;">{{ $motor }}</div></td>
              <td style="padding:11px 14px;">
                <div><strong>{{ $wf->nama_pelanggan ?? 'Umum' }}</strong></div>
                <div style="font-size:12px;color:#475569;">Mekanik: {{ $wf->nama_mekanik ?? '-' }}</div>
              </td>
              <td style="padding:11px 14px;color:#334155;">{{ $keluhan }}</td>
              <td style="padding:11px 14px;"><span style="background:{{ $stBg }};color:{{ $stColor }};padding:4px 11px;border-radius:999px;font-size:11px;font-weight:800;">{{ $st }}</span></td>
              <td style="padding:11px 14px;white-space:nowrap;">
                <button type="button" data-type="wo" data-id="{{ $wf->id }}" data-payload="{{ json_encode(['no_wo' => $noWo, 'plat' => $plat, 'motor' => $motor, 'keluhan' => $keluhan, 'status' => $stRaw]) }}" onclick="openLapEditFromBtn(this)" style="padding:5px 11px;border-radius:8px;border:1px solid #bfdbfe;background:#eff6ff;color:#1d4ed8;font-size:12px;font-weight:700;cursor:pointer;margin-right:4px;">Edit</button>
                <form action="{{ url('/pembina/laporan-crud/work-order/' . $wf->id . '/delete') }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus Work Order {{ $noWo }} ini?')">
                  @csrf
<input type="hidden" name="harga_modal" value="0">
                  <button type="submit" style="padding:5px 11px;border-radius:8px;border:1px solid #fecaca;background:#fef2f2;color:#b91c1c;font-size:12px;font-weight:700;cursor:pointer;">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" style="text-align:center;color:#64748b;padding:18px;">Belum ada data Work Order dari Admin.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{-- TABEL AUDIT TARIF JASA --}}
  <div style="background:#ffffff;border:1px solid rgba(37,99,235,0.16);border-radius:20px;padding:22px 24px;box-shadow:0 12px 28px rgba(30,58,138,0.08);margin-top:22px;">
    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;padding-bottom:14px;margin-bottom:16px;border-bottom:1px solid rgba(37,99,235,0.14);">
      <div>
        <h3 style="margin:0 0 4px 0;font-size:17px;font-weight:800;color:#0f172a;">Audit Perubahan &amp; Input Tarif Jasa Servis</h3>
        <p style="margin:0;font-size:12.5px;color:#475569;">Pengawasan ketat setiap penambahan atau perubahan tarif jasa oleh Admin/Pembina.</p>
      </div>
      <span style="display:inline-flex;align-items:center;padding:5px 13px;border-radius:999px;background:#fef3c7;color:#b45309;border:1px solid #fde68a;font-size:12px;font-weight:800;">
        {{ $jasaAudits->count() }} Riwayat Perubahan
      </span>
    </div>
    <div style="overflow-x:auto;border-radius:14px;border:1px solid rgba(37,99,235,0.16);">
      <table style="width:100%;border-collapse:collapse;">
        <thead>
          <tr style="background:#eff6ff;color:#1e3a8a;font-size:11.5px;font-weight:800;text-transform:uppercase;text-align:left;">
            <th style="padding:11px 14px;">Hari, Tanggal &amp; Jam Input</th>
            <th style="padding:11px 14px;">Petugas Pengubah</th>
            <th style="padding:11px 14px;">Aksi</th>
            <th style="padding:11px 14px;">Kode &amp; Nama Jasa</th>
            <th style="padding:11px 14px;">Detail Perubahan Harga</th>
            <th style="padding:11px 14px;">Aksi Pembina</th>
          </tr>
        </thead>
        <tbody>
          @forelse($jasaAudits as $ja)
            @php
              $wt = $formatWaktuLengkap($ja->created_at ?? null);
              $badgeBg = $ja->aksi === 'UBAH_HARGA' ? '#fef3c7' : ($ja->aksi === 'HAPUS' ? '#fee2e2' : '#ecfdf5');
              $badgeClr = $ja->aksi === 'UBAH_HARGA' ? '#b45309' : ($ja->aksi === 'HAPUS' ? '#b91c1c' : '#047857');
              $aksiLabel = $ja->aksi === 'UBAH_HARGA' ? 'UBAH TARIF' : ($ja->aksi === 'HAPUS' ? 'HAPUS JASA' : 'INPUT BARU');
            @endphp
            <tr style="border-bottom:1px solid rgba(37,99,235,0.10);font-size:13px;color:#0f172a;">
              <td style="padding:11px 14px;min-width:185px;">
                <div style="font-weight:700;color:#1e3a8a;">{{ $wt['hari_tgl'] }}</div>
                <div style="font-size:11.5px;color:#64748b;">{{ $wt['jam'] }}</div>
              </td>
              <td style="padding:11px 14px;">
                <div style="font-weight:700;">{{ $ja->actor_name }}</div>
                <span style="display:inline-block;margin-top:2px;background:#f1f5f9;color:#475569;padding:2px 8px;border-radius:999px;font-size:10.5px;font-weight:700;">{{ strtoupper($ja->actor_role) }}</span>
              </td>
              <td style="padding:11px 14px;"><span style="background:{{ $badgeBg }};color:{{ $badgeClr }};padding:4px 10px;border-radius:999px;font-size:11px;font-weight:800;">{{ $aksiLabel }}</span></td>
              <td style="padding:11px 14px;"><strong>{{ $ja->kode_jasa }}</strong><div style="font-size:12.5px;color:#334155;">{{ $ja->nama_jasa }}</div></td>
              <td style="padding:11px 14px;font-weight:600;">{{ $ja->detail_perubahan }}</td>
              <td style="padding:11px 14px;white-space:nowrap;">
                <button type="button" data-type="audit" data-id="{{ $ja->id }}" data-payload="{{ json_encode(['kode_jasa' => $ja->kode_jasa, 'nama_jasa' => $ja->nama_jasa, 'detail' => $ja->detail_perubahan]) }}" onclick="openLapEditFromBtn(this)" style="padding:5px 11px;border-radius:8px;border:1px solid #bfdbfe;background:#eff6ff;color:#1d4ed8;font-size:12px;font-weight:700;cursor:pointer;margin-right:4px;">Edit</button>
                <form action="{{ url('/pembina/laporan-crud/audit-jasa/' . $ja->id . '/delete') }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus catatan audit jasa {{ $ja->kode_jasa }} ini?')">
                  @csrf
<input type="hidden" name="harga_modal" value="0">
                  <button type="submit" style="padding:5px 11px;border-radius:8px;border:1px solid #fecaca;background:#fef2f2;color:#b91c1c;font-size:12px;font-weight:700;cursor:pointer;">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" style="text-align:center;color:#64748b;padding:18px;">Belum ada riwayat perubahan tarif jasa servis.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{-- TABEL AUDIT PERUBAHAN & HAPUS MASTER SPAREPART + TOMBOL KEMBALIKAN --}}
  <div style="background:#ffffff;border:1px solid rgba(37,99,235,0.16);border-radius:20px;padding:22px 24px;box-shadow:0 12px 28px rgba(30,58,138,0.08);margin-top:22px;">
    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;padding-bottom:14px;margin-bottom:16px;border-bottom:1px solid rgba(37,99,235,0.14);">
      <div>
        <h3 style="margin:0 0 4px 0;font-size:17px;font-weight:800;color:#0f172a;">Audit Perubahan &amp; Hapus Master Sparepart (Input Admin)</h3>
        <p style="margin:0;font-size:12.5px;color:#475569;">Catatan setiap penambahan, perubahan harga/HPP/stok, maupun penghapusan barang sparepart (dapat dipulihkan Pembina kapan saja).</p>
      </div>
      <span style="display:inline-flex;align-items:center;padding:5px 13px;border-radius:999px;background:#eff6ff;color:#1d4ed8;border:1px solid rgba(37,99,235,0.24);font-size:12px;font-weight:800;">
        {{ $spAudits->count() }} Aktivitas Sparepart
      </span>
    </div>
    <div style="overflow-x:auto;border-radius:14px;border:1px solid rgba(37,99,235,0.16);">
      <table style="width:100%;border-collapse:collapse;">
        <thead>
          <tr style="background:#eff6ff;color:#1e3a8a;font-size:11.5px;font-weight:800;text-transform:uppercase;text-align:left;">
            <th style="padding:11px 14px;">Hari, Tanggal &amp; Jam Input</th>
            <th style="padding:11px 14px;">Petugas Pengubah</th>
            <th style="padding:11px 14px;">Aksi</th>
            <th style="padding:11px 14px;">SKU &amp; Nama Sparepart</th>
            <th style="padding:11px 14px;">Detail Perubahan</th>
            <th style="padding:11px 14px;">Aksi Pembina</th>
          </tr>
        </thead>
        <tbody>
          @forelse($spAudits as $sa)
            @php
              $ws = $formatWaktuLengkap($sa->created_at ?? null);
              $sBg = $sa->aksi === 'EDIT' ? '#fef3c7' : ($sa->aksi === 'HAPUS' ? '#fee2e2' : ($sa->aksi === 'PULIHKAN' ? '#dbeafe' : '#ecfdf5'));
              $sClr = $sa->aksi === 'EDIT' ? '#b45309' : ($sa->aksi === 'HAPUS' ? '#b91c1c' : ($sa->aksi === 'PULIHKAN' ? '#1d4ed8' : '#047857'));
              $sLbl = $sa->aksi === 'EDIT' ? 'EDIT DATA' : ($sa->aksi === 'HAPUS' ? 'HAPUS BARANG' : ($sa->aksi === 'PULIHKAN' ? 'PULIHKAN DATA' : 'INPUT BARU'));
            @endphp
            <tr style="border-bottom:1px solid rgba(37,99,235,0.10);font-size:13px;color:#0f172a;">
              <td style="padding:11px 14px;min-width:185px;">
                <div style="font-weight:700;color:#1e3a8a;">{{ $ws['hari_tgl'] }}</div>
                <div style="font-size:11.5px;color:#64748b;">{{ $ws['jam'] }}</div>
              </td>
              <td style="padding:11px 14px;">
                <div style="font-weight:700;">{{ $sa->actor_name }}</div>
                <span style="display:inline-block;margin-top:2px;background:#f1f5f9;color:#475569;padding:2px 8px;border-radius:999px;font-size:10.5px;font-weight:700;">{{ strtoupper($sa->actor_role) }}</span>
              </td>
              <td style="padding:11px 14px;"><span style="background:{{ $sBg }};color:{{ $sClr }};padding:4px 10px;border-radius:999px;font-size:11px;font-weight:800;">{{ $sLbl }}</span></td>
              <td style="padding:11px 14px;"><strong>{{ $sa->kode_sku }}</strong><div style="font-size:12.5px;color:#334155;">{{ $sa->nama_sparepart }}</div></td>
              <td style="padding:11px 14px;font-weight:600;">{{ $sa->detail_perubahan }}</td>
              <td style="padding:11px 14px;white-space:nowrap;">
                @if($sa->aksi === 'HAPUS')
                  @if(empty($sa->restored_at))
                    <form action="{{ url('/pembina/laporan-crud/audit-sparepart/' . $sa->id . '/restore') }}" method="POST" style="display:inline;" onsubmit="return confirm('Kembalikan sparepart {{ $sa->nama_sparepart }} ke katalog aktif?')">
                      @csrf
<input type="hidden" name="harga_modal" value="0">
                      <button type="submit" style="padding:5px 11px;border-radius:8px;border:1px solid #6ee7b7;background:#ecfdf5;color:#047857;font-size:12px;font-weight:800;cursor:pointer;margin-right:4px;">↺ Kembalikan</button>
                    </form>
                  @else
                    <span style="display:inline-block;padding:4px 9px;border-radius:8px;background:#f1f5f9;color:#475569;font-size:11px;font-weight:700;margin-right:4px;">✓ Sudah Dikembalikan</span>
                  @endif
                @endif
                <button type="button" data-type="audit_sp" data-id="{{ $sa->id }}" data-payload="{{ json_encode(['kode_sku' => $sa->kode_sku, 'nama_sparepart' => $sa->nama_sparepart, 'detail' => $sa->detail_perubahan]) }}" onclick="openLapEditFromBtn(this)" style="padding:5px 11px;border-radius:8px;border:1px solid #bfdbfe;background:#eff6ff;color:#1d4ed8;font-size:12px;font-weight:700;cursor:pointer;margin-right:4px;">Edit</button>
                <form action="{{ url('/pembina/laporan-crud/audit-sparepart/' . $sa->id . '/delete') }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus catatan audit sparepart {{ $sa->kode_sku }} ini?')">
                  @csrf
<input type="hidden" name="harga_modal" value="0">
                  <button type="submit" style="padding:5px 11px;border-radius:8px;border:1px solid #fecaca;background:#fef2f2;color:#b91c1c;font-size:12px;font-weight:700;cursor:pointer;">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" style="text-align:center;color:#64748b;padding:18px;">Belum ada riwayat perubahan atau penghapusan sparepart.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{-- MODAL EDIT KHUSUS PEMBINA --}}
  <div id="hgLapEditBackdrop" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,0.52);backdrop-filter:blur(3px);z-index:99999;align-items:center;justify-content:center;padding:18px;">
    <div style="background:#ffffff;border:1px solid rgba(37,99,235,0.2);border-radius:20px;max-width:480px;width:100%;padding:24px 26px;box-shadow:0 24px 48px rgba(15,23,42,0.22);">
      <div style="display:flex;align-items:center;justify-content:space-between;padding-bottom:14px;margin-bottom:16px;border-bottom:1px solid rgba(37,99,235,0.14);">
        <div>
          <h3 id="hgLapEditTitle" style="margin:0 0 3px 0;font-size:17px;font-weight:800;color:#0f172a;">Edit Data Laporan</h3>
          <p id="hgLapEditSub" style="margin:0;font-size:12px;color:#475569;">Koreksi data laporan langsung oleh Pembina.</p>
        </div>
        <button type="button" onclick="closeLapEditModal()" style="width:32px;height:32px;border-radius:9px;border:1px solid #cbd5e1;background:#f8fafc;color:#334155;font-weight:800;cursor:pointer;">✕</button>
      </div>
      <form id="hgLapEditForm" method="POST" style="display:flex;flex-direction:column;gap:13px;">
        @csrf
<input type="hidden" name="harga_modal" value="0">
        <div id="hgLapEditFields" style="display:flex;flex-direction:column;gap:12px;"></div>
        <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:6px;">
          <button type="button" onclick="closeLapEditModal()" style="height:39px;padding:0 16px;border-radius:10px;border:1px solid #cbd5e1;background:#ffffff;color:#334155;font-weight:700;cursor:pointer;">Batal</button>
          <button type="submit" style="height:39px;padding:0 20px;border-radius:10px;border:0;background:linear-gradient(135deg,#3b82f6,#2563eb);color:#ffffff;font-weight:800;cursor:pointer;">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>

  <script>
  function closeLapEditModal() { document.getElementById('hgLapEditBackdrop').style.display = 'none'; }
  function openLapEditFromBtn(btn) {
    try {
      const type = btn.getAttribute('data-type');
      const id = btn.getAttribute('data-id');
      const data = JSON.parse(btn.getAttribute('data-payload') || '{}');
      openLapEditModal(type, id, data);
    } catch (err) { alert('Gagal memuat data edit: ' + err.message); }
  }
  function openLapEditModal(type, id, data) {
    const backdrop = document.getElementById('hgLapEditBackdrop');
    const title = document.getElementById('hgLapEditTitle');
    const sub = document.getElementById('hgLapEditSub');
    const form = document.getElementById('hgLapEditForm');
    const fields = document.getElementById('hgLapEditFields');
    const inpStyle = 'width:100%;height:39px;padding:7px 12px;border-radius:10px;border:1px solid #bfdbfe;box-sizing:border-box;font-size:13px;';
    const lblStyle = 'display:block;font-size:12px;font-weight:700;color:#1e3a8a;margin-bottom:5px;';

    if (type === 'transaksi') {
      title.textContent = 'Edit Transaksi: ' + (data.kode || '');
      sub.textContent = 'Perbarui metode pembayaran, nominal masuk, atau catatan rincian.';
      form.action = '/pembina/laporan-crud/transaksi/' + id + '/update';
      fields.innerHTML = `
        <div><label style="${lblStyle}">Metode Pembayaran</label><select name="metode_pembayaran" style="${inpStyle}"><option value="tunai" ${data.metode === 'tunai' ? 'selected' : ''}>Tunai</option><option value="transfer" ${data.metode === 'transfer' ? 'selected' : ''}>Transfer</option><option value="qris" ${data.metode === 'qris' ? 'selected' : ''}>QRIS</option></select></div>
        <div><label style="${lblStyle}">Total Nominal (Rp)</label><input type="number" name="total_nominal" value="${data.nominal || 0}" min="0" required style="${inpStyle}"></div>
        <div><label style="${lblStyle}">Rincian / Catatan</label><textarea name="catatan" rows="3" style="width:100%;padding:8px 12px;border-radius:10px;border:1px solid #bfdbfe;box-sizing:border-box;font-size:13px;">${data.catatan || ''}</textarea></div>`;
    } else if (type === 'wo') {
      title.textContent = 'Edit Work Order: ' + (data.no_wo || '');
      sub.textContent = 'Perbarui plat nomor, kendaraan, keluhan, atau status pengerjaan.';
      form.action = '/pembina/laporan-crud/work-order/' + id + '/update';
      fields.innerHTML = `
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
          <div><label style="${lblStyle}">Plat Nomor</label><input type="text" name="plat_nomor" value="${data.plat || ''}" required style="${inpStyle}"></div>
          <div><label style="${lblStyle}">Jenis Kendaraan</label><input type="text" name="jenis_kendaraan" value="${data.motor || ''}" required style="${inpStyle}"></div>
        </div>
        <div><label style="${lblStyle}">Keluhan Servis</label><input type="text" name="keluhan" value="${data.keluhan || ''}" style="${inpStyle}"></div>
        <div><label style="${lblStyle}">Status Pengerjaan</label><select name="status" style="${inpStyle}"><option value="Antre" ${/antre/i.test(data.status) ? 'selected' : ''}>Antre</option><option value="Proses" ${/proses/i.test(data.status) ? 'selected' : ''}>Proses</option><option value="Selesai" ${/selesai/i.test(data.status) ? 'selected' : ''}>Selesai</option><option value="Lunas" ${/lunas/i.test(data.status) ? 'selected' : ''}>Lunas</option></select></div>`;
    } else if (type === 'audit_sp') {
      title.textContent = 'Edit Catatan Audit Sparepart: ' + (data.kode_sku || '');
      sub.textContent = 'Perbarui SKU, nama sparepart, atau keterangan perubahan.';
      form.action = '/pembina/laporan-crud/audit-sparepart/' + id + '/update';
      fields.innerHTML = `
        <div style="display:grid;grid-template-columns:1fr 2fr;gap:10px;">
          <div><label style="${lblStyle}">Kode SKU</label><input type="text" name="kode_sku" value="${data.kode_sku || ''}" required style="${inpStyle}"></div>
          <div><label style="${lblStyle}">Nama Sparepart</label><input type="text" name="nama_sparepart" value="${data.nama_sparepart || ''}" required style="${inpStyle}"></div>
        </div>
        <div><label style="${lblStyle}">Detail Perubahan</label><textarea name="detail_perubahan" rows="3" style="width:100%;padding:8px 12px;border-radius:10px;border:1px solid #bfdbfe;box-sizing:border-box;font-size:13px;">${data.detail || ''}</textarea></div>`;
    } else if (type === 'audit') {
      title.textContent = 'Edit Catatan Audit Jasa: ' + (data.kode_jasa || '');
      sub.textContent = 'Perbarui kode, nama jasa, atau keterangan audit.';
      form.action = '/pembina/laporan-crud/audit-jasa/' + id + '/update';
      fields.innerHTML = `
        <div style="display:grid;grid-template-columns:1fr 2fr;gap:10px;">
          <div><label style="${lblStyle}">Kode Jasa</label><input type="text" name="kode_jasa" value="${data.kode_jasa || ''}" required style="${inpStyle}"></div>
          <div><label style="${lblStyle}">Nama Jasa</label><input type="text" name="nama_jasa" value="${data.nama_jasa || ''}" required style="${inpStyle}"></div>
        </div>
        <div><label style="${lblStyle}">Detail Perubahan</label><textarea name="detail_perubahan" rows="3" style="width:100%;padding:8px 12px;border-radius:10px;border:1px solid #bfdbfe;box-sizing:border-box;font-size:13px;">${data.detail || ''}</textarea></div>`;
    }
    backdrop.style.display = 'flex';
  }
  </script>
@endif
{{-- END_HG_PEMBINA_LAPORAN_ALL_LOGS --}}
<style id="hg-modal-edit-fix">
    /* Rapikan layout modal Edit Transaksi di Laporan Pembina */
    [id*="edit" i] form,
    [class*="modal" i] form {
        display: flex !important;
        flex-direction: column !important;
        gap: 14px !important;
        width: 100% !important;
    }
    [id*="edit" i] form > div,
    [class*="modal" i] form > div {
        width: 100% !important;
        max-width: 100% !important;
        grid-column: 1 / -1 !important;
        margin-left: 0 !important;
    }
    [id*="edit" i] form input,
    [id*="edit" i] form select,
    [id*="edit" i] form textarea,
    [class*="modal" i] form input,
    [class*="modal" i] form select,
    [class*="modal" i] form textarea {
        width: 100% !important;
        box-sizing: border-box !important;
    }
    [id*="edit" i] form > div:last-child,
    [class*="modal" i] form > div:last-child {
        display: flex !important;
        flex-direction: row !important;
        justify-content: flex-end !important;
        align-items: center !important;
        gap: 10px !important;
        margin-top: 8px !important;
        padding-top: 14px !important;
        border-top: 1px solid #e2e8f0 !important;
    }
    [id*="edit" i] form > div:last-child button,
    [class*="modal" i] form > div:last-child button {
        width: auto !important;
        min-width: 120px !important;
        margin: 0 !important;
    }
    /* Tombol close X di pojok kanan atas modal agar tidak melebar */
    [id*="edit" i] button[onclick*="close" i],
    [id*="edit" i] button[type="button"]:first-of-type {
        width: 36px !important;
        height: 36px !important;
        min-width: 36px !important;
        padding: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        border-radius: 10px !important;
    }
</style>
@endsection
