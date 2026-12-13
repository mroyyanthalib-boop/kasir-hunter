<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, viewport-fit=cover">
  <title>@yield('title', 'Hunter Garage')</title>
  <style>
    @keyframes fadeSlide {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    @keyframes shimmerSweep {
      0% { transform: translateX(-130%) skewX(-18deg); }
      100% { transform: translateX(240%) skewX(-18deg); }
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: -apple-system, BlinkMacSystemFont, "SF Pro Display", "SF Pro Text", "Inter", system-ui, sans-serif;
      background:
        radial-gradient(circle at 12% 8%, rgba(59, 130, 246, 0.16) 0%, transparent 42%),
        radial-gradient(circle at 90% 18%, rgba(37, 99, 235, 0.14) 0%, transparent 45%),
        linear-gradient(135deg, #dbeafe 0%, #eff6ff 52%, #bfdbfe 100%);
      color: #0f172a;
      min-height: 100vh;
      line-height: 1.5;
      -webkit-font-smoothing: antialiased;
    }
    .app-frame { display: flex; min-height: 100vh; width: 100%; }
    .sidebar {
      width: 266px;
      flex-shrink: 0;
      padding: 22px 15px;
      background: linear-gradient(180deg, rgba(219, 234, 254, 0.98) 0%, rgba(191, 219, 254, 0.94) 100%);
      border-right: 1px solid rgba(37, 99, 235, 0.18);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      position: sticky;
      top: 0;
      height: 100vh;
      box-shadow: 8px 0 28px rgba(37, 99, 235, 0.08);
    }
    .brand-box {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 4px 10px 18px;
      margin-bottom: 12px;
      border-bottom: 1px solid rgba(37, 99, 235, 0.15);
    }
    .brand-avatar {
      width: 46px;
      height: 46px;
      border-radius: 14px;
      background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
      color: #ffffff;
      font-weight: 800;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      box-shadow: 0 10px 22px rgba(37, 99, 235, 0.28);
    }
    .brand-name { font-weight: 800; font-size: 17px; color: #0f172a; letter-spacing: -0.02em; }
    .nav-list { display: flex; flex-direction: column; gap: 6px; }
    .nav-item {
      display: flex;
      align-items: center;
      padding: 10.5px 14px;
      border-radius: 12px;
      text-decoration: none;
      color: #1e3a8a;
      font-weight: 600;
      font-size: 13.5px;
      transition: transform 0.18s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.18s ease, box-shadow 0.18s ease, color 0.18s ease;
    }
    .nav-item:hover { background: rgba(255, 255, 255, 0.9); transform: translateX(4px); color: #1d4ed8; }
    .nav-item.active {
      background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
      color: #ffffff;
      font-weight: 700;
      box-shadow: 0 10px 20px rgba(37, 99, 235, 0.28);
    }
    .sidebar-foot { display: none; }
    .main-col { flex: 1; min-width: 0; padding: 20px 28px 42px; animation: fadeSlide 0.28s cubic-bezier(0.22, 1, 0.36, 1); }
    .top-greet {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      margin-bottom: 18px;
      padding: 13px 20px;
      border-radius: 18px;
      background: rgba(255, 255, 255, 0.92);
      backdrop-filter: blur(14px);
      border: 1px solid rgba(37, 99, 235, 0.16);
      box-shadow: 0 8px 22px rgba(30, 58, 138, 0.06);
    }
    .badge {
      padding: 5px 13px;
      border-radius: 999px;
      background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
      color: #1d4ed8;
      border: 1px solid rgba(37, 99, 235, 0.22);
      font-size: 11.5px;
      font-weight: 800;
      letter-spacing: 0.06em;
    }
    .greet-date { font-size: 13px; font-weight: 600; color: #475569; }
    .btn {
      border: 0;
      border-radius: 10px;
      padding: 8px 16px;
      font-size: 13px;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.16s ease;
    }
    .btn:hover { transform: translateY(-1px); }
    .btn-soft { background: #eff6ff; color: #1d4ed8; border: 1px solid rgba(37, 99, 235, 0.26); }
    .btn-soft:hover { background: #dbeafe; }
    .alert-ok {
      margin-bottom: 16px;
      padding: 12px 16px;
      border-radius: 12px;
      background: #e0f2fe;
      border: 1px solid #38bdf8;
      color: #0369a1;
      font-size: 13px;
      font-weight: 700;
    }
    .alert-err {
      margin-bottom: 16px;
      padding: 12px 16px;
      border-radius: 12px;
      background: #ffe4e6;
      border: 1px solid #fb7185;
      color: #be123c;
      font-size: 13px;
      font-weight: 700;
    }

    /* Kartu Section & Futuristic KPI Grid */
    .main-col > div:not(.top-greet):not(.alert-ok):not(.alert-err),
    .main-col > section {
      background: rgba(255, 255, 255, 0.94);
      backdrop-filter: blur(14px);
      border: 1px solid rgba(37, 99, 235, 0.16);
      border-radius: 20px;
      padding: 22px 26px;
      box-shadow: 0 14px 32px rgba(37, 99, 235, 0.09);
      margin-bottom: 18px;
    }

    .hg-kpi-grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 16px;
    }

    .hg-kpi-card {
      position: relative;
      overflow: hidden;
      background: linear-gradient(160deg, #ffffff 0%, #eff6ff 100%);
      border: 1px solid rgba(37, 99, 235, 0.20);
      border-top: 3px solid #2563eb;
      border-radius: 16px;
      padding: 18px 20px;
      box-shadow: 0 8px 22px rgba(37, 99, 235, 0.08);
      transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .hg-kpi-card:hover {
      transform: translateY(-3px);
      border-color: rgba(37, 99, 235, 0.42);
      box-shadow: 0 16px 32px rgba(37, 99, 235, 0.16);
    }

    .hg-kpi-card::after {
      content: "";
      position: absolute;
      inset: 0;
      width: 45%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.65), transparent);
      transform: translateX(-130%) skewX(-18deg);
      pointer-events: none;
    }

    .hg-kpi-card:hover::after {
      animation: shimmerSweep 0.75s ease;
    }

    .hg-kpi-title {
      font-size: 11.5px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      color: #1e3a8a;
      margin-bottom: 8px;
    }

    .hg-kpi-val {
      font-size: 22px;
      font-weight: 800;
      color: #1d4ed8;
      letter-spacing: -0.02em;
    }

    .hg-kpi-sub {
      margin-top: 8px;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 11px;
      font-weight: 700;
      color: #2563eb;
      background: #dbeafe;
      padding: 3px 9px;
      border-radius: 999px;
    }

    .hg-bar-track {
      width: 100%;
      height: 8px;
      border-radius: 999px;
      background: #dbeafe;
      overflow: hidden;
      margin: 6px 0 12px;
    }

    .hg-bar-fill {
      height: 100%;
      border-radius: 999px;
      background: linear-gradient(90deg, #60a5fa 0%, #2563eb 100%);
      transition: width 0.45s ease;
    }

    .main-col h2 {
      font-size: 18px;
      font-weight: 800;
      margin: 0 0 14px;
      padding-bottom: 10px;
      border-bottom: 1px solid rgba(37, 99, 235, 0.14);
      color: #0f172a;
    }
    .main-col h3 { font-size: 15px; font-weight: 800; margin: 18px 0 10px; color: #1e3a8a; }

    .main-col form:not([action*="logout"]) {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 12px 16px;
      align-items: end;
      margin-bottom: 14px;
    }
    .main-col form:not([action*="logout"]) > div,
    .main-col form:not([action*="logout"]) > p {
      display: flex;
      flex-direction: column;
      gap: 5px;
      margin: 0;
    }
    .main-col label { font-size: 12.5px; font-weight: 700; color: #1e3a8a; }
    .main-col input:not([type="checkbox"]):not([type="radio"]),
    .main-col select,
    .main-col textarea {
      width: 100%;
      padding: 8.5px 12px;
      border-radius: 10px;
      border: 1px solid rgba(37, 99, 235, 0.26);
      background: #ffffff;
      color: #0f172a;
      font-size: 13px;
    }
    .main-col input:focus,
    .main-col select:focus,
    .main-col textarea:focus {
      outline: none;
      border-color: #2563eb;
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.16);
    }
    .main-col button:not(.btn),
    .main-col input[type="submit"]:not(.btn) {
      padding: 9px 16px;
      border-radius: 10px;
      border: 0;
      background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
      color: #ffffff;
      font-weight: 700;
      font-size: 13px;
      cursor: pointer;
      box-shadow: 0 6px 14px rgba(37, 99, 235, 0.22);
      width: fit-content;
      min-width: 140px;
      transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .main-col button:not(.btn):hover,
    .main-col input[type="submit"]:not(.btn):hover {
      transform: translateY(-1px);
      box-shadow: 0 8px 18px rgba(37, 99, 235, 0.28);
    }
    .main-col table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
      background: #ffffff;
      border-radius: 14px;
      overflow: hidden;
      border: 1px solid rgba(37, 99, 235, 0.15);
      margin-top: 12px;
    }
    .main-col th {
      text-align: left;
      padding: 11px 14px;
      background: linear-gradient(180deg, #eff6ff 0%, #dbeafe 100%);
      color: #1e3a8a;
      font-size: 11.5px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      border-bottom: 1px solid rgba(37, 99, 235, 0.22);
    }
    .main-col td {
      padding: 10.5px 14px;
      font-size: 13px;
      border-bottom: 1px solid rgba(37, 99, 235, 0.08);
      vertical-align: middle;
    }
    .main-col tbody tr:hover td { background: rgba(239, 246, 255, 0.82); }

    @media (max-width: 1120px) {
      .hg-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 1024px) {
      .main-col form:not([action*="logout"]) { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 820px) {
      .app-frame { flex-direction: column; }
      .sidebar { width: 100%; height: auto; position: static; border-right: 0; border-bottom: 1px solid rgba(37, 99, 235, 0.16); }
      .main-col { padding: 16px 14px 32px; }
      .hg-kpi-grid { grid-template-columns: 1fr; }
      .main-col form:not([action*="logout"]) { grid-template-columns: 1fr; }
    }
  </style>
  @stack('styles')
{{-- HG_TOPBAR_LOCK --}}
<style>
  .topbar, header.topbar, .main-header {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    flex-wrap: nowrap !important;
    width: 100% !important;
    box-sizing: border-box !important;
  }
  .topbar form, header.topbar form, form[action*="logout"] {
    display: inline-flex !important;
    width: auto !important;
    max-width: max-content !important;
    margin: 0 0 0 auto !important;
    padding: 0 !important;
  }
  .topbar form button, header.topbar form button, form[action*="logout"] button {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: auto !important;
    min-width: 78px !important;
    max-width: max-content !important;
    height: 34px !important;
    padding: 0 16px !important;
    border-radius: 10px !important;
    background: #ffffff !important;
    color: #1d4ed8 !important;
    border: 1px solid rgba(37, 99, 235, 0.24) !important;
    font-size: 12.5px !important;
    font-weight: 700 !important;
    box-shadow: 0 2px 6px rgba(30, 58, 138, 0.06) !important;
    cursor: pointer !important;
  }
  .topbar form button:hover, form[action*="logout"] button:hover {
    background: #eff6ff !important;
  }
</style>
{{-- END_HG_TOPBAR_LOCK --}}
</head>
<body>
  @php
    $authUser = auth()->user();
    $role = $authUser?->role ?? 'admin';
    $profilUrl = $role === 'pembina' ? route('pembina.profil.edit') : (\Illuminate\Support\Facades\Route::has('admin.profil.edit') ? route('admin.profil.edit') : url('/admin/profil'));
    $avatarFile = !empty($authUser?->foto) ? basename((string) $authUser->foto) : null;
  @endphp
  <div class="app-frame">
    <aside class="sidebar">
      <div>
        <div class="brand-box">
          <div class="brand-avatar">
            <img src="{{ asset('images/hunter-logo1.jpg') }}" alt="Hunter Garage" style="width:100%;height:100%;object-fit:contain;display:block;border-radius:11px;">
          </div>
          <div class="brand-name">Hunter Garage</div>
        </div>
        <nav class="nav-list">
          @if($role === 'pembina')
            <a href="{{ route('pembina.dashboard') }}" class="nav-item {{ request()->routeIs('pembina.dashboard') ? 'active' : '' }}">Dashboard Analitik</a>
            <a href="{{ route('pembina.spareparts.index') }}" class="nav-item {{ request()->routeIs('pembina.spareparts.*') ? 'active' : '' }}">Master Sparepart &amp; HPP</a>
            <a href="{{ route('pembina.jasa_supplier.index') }}" class="nav-item {{ request()->routeIs('pembina.jasa_supplier.*') ? 'active' : '' }}">Tarif Jasa &amp; Supplier</a>
            <a href="{{ route('pembina.audit.index') }}" class="nav-item {{ request()->routeIs('pembina.audit.*') ? 'active' : '' }}">Audit &amp; Kartu Stok</a>
            <a href="{{ route('pembina.pengeluaran.index') }}" class="nav-item {{ request()->routeIs('pembina.pengeluaran.*') ? 'active' : '' }}">Pengeluaran</a>
            <a href="{{ url('/pembina/pemasukan') }}" class="nav-item {{ request()->is('pembina/pemasukan*') ? 'active' : '' }}">Pemasukan</a>
            <a href="{{ route('pembina.laporan.index') }}" class="nav-item {{ request()->routeIs('pembina.laporan.*') ? 'active' : '' }}">Laporan</a>
            <a href="{{ route('pembina.akun.index') }}" class="nav-item {{ request()->routeIs('pembina.akun.*') ? 'active' : '' }}">Kelola Akun</a>
          @else
                        <a href="{{ url('/admin/dashboard') }}" class="nav-item {{ request()->is('admin/dashboard*') ? 'active' : '' }}">Dashboard Analitik</a>
            <a href="{{ \Illuminate\Support\Facades\Route::has('admin.kasir.index') ? route('admin.kasir.index') : url('/admin/kasir') }}" class="nav-item {{ request()->routeIs('admin.kasir.*') || request()->is('admin/kasir*') ? 'active' : '' }}">POS &amp; Kasir</a>
            <a href="{{ \Illuminate\Support\Facades\Route::has('admin.wo.index') ? route('admin.wo.index') : url('/admin/work-orders') }}" class="nav-item {{ request()->routeIs('admin.wo.*') || request()->is('admin/wo*') || request()->is('admin/work-order*') ? 'active' : '' }}">Work Order &amp; Servis</a>
            <a href="{{ url('/admin/spareparts') }}" class="nav-item {{ request()->is('admin/spareparts*') ? 'active' : '' }}">Master Sparepart &amp; HPP</a>
            <a href="{{ url('/admin/jasa-supplier') }}" class="nav-item {{ request()->is('admin/jasa-supplier*') ? 'active' : '' }}">Tarif Jasa &amp; Supplier</a>
            <a href="{{ url('/admin/audit-stok') }}" class="nav-item {{ request()->is('admin/audit-stok*') ? 'active' : '' }}">Audit &amp; Kartu Stok</a>
            <a href="{{ url('/admin/pengeluaran') }}" class="nav-item {{ request()->is('admin/pengeluaran*') ? 'active' : '' }}">Pengeluaran</a>
            <a href="{{ url('/admin/pemasukan') }}" class="nav-item {{ request()->is('admin/pemasukan*') ? 'active' : '' }}">Pemasukan</a>
            <a href="{{ url('/admin/laporan') }}" class="nav-item {{ request()->is('admin/laporan*') ? 'active' : '' }}">Laporan</a>
            <a href="{{ url('/admin/profil') }}" class="nav-item {{ request()->is('admin/profil*') ? 'active' : '' }}">Profil Akun</a>
@endif
        </nav>
      </div>
    </aside>
    <main class="main-col">
      <div class="top-greet">
        <div style="display:flex;align-items:center;gap:12px;">
          <span class="badge">{{ strtoupper($role) }}</span>
          <div class="greet-date">{{ now()->translatedFormat('l, d M Y') }}</div>
        </div>
        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
          @csrf
<input type="hidden" name="harga_modal" value="0">
          <button type="submit" class="btn btn-soft">Keluar</button>
        </form>
      </div>
      @if(session('success'))<div class="alert-ok">{{ session('success') }}</div>@endif
      @if($errors->any())<div class="alert-err">{{ $errors->first() }}</div>@endif
      @yield('content')
<!-- HG_FOOTER_START -->
<footer class="hg-app-footer no-print">
  <div class="hg-app-footer-inner">
    <div class="hg-app-footer-left">
      <div class="hg-app-footer-brand">Bengkel Hunter Garage &amp; Hunter Shop</div>
      <div class="hg-app-footer-meta">Jl. Taruna Praja Raya, Banjarbaru Utara &bull; Sistem POS &amp; Inventori Bengkel</div>
    </div>
    <div class="hg-app-footer-right">
      <span class="hg-app-footer-badge">PEMBINA &bull; ADMIN</span>
      <span class="hg-app-footer-copy">&copy; {{ date('Y') }} Hunter Garage. Hak cipta dilindungi.</span>
    </div>
  </div>
</footer>

<style>
  .hg-app-footer {
    margin-top: 28px;
    padding: 0 2px 6px 2px;
  }

  .hg-app-footer-inner {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px 18px;
    padding: 16px 22px;
    border-radius: 18px;
    background: linear-gradient(135deg, #eff6ff 0%, #ffffff 100%);
    border: 1px solid rgba(37, 99, 235, 0.18);
    box-shadow: 0 8px 22px rgba(30, 58, 138, 0.06);
  }

  .hg-app-footer-left {
    display: flex;
    flex-direction: column;
    gap: 3px;
  }

  .hg-app-footer-brand {
    font-size: 13.5px;
    font-weight: 800;
    color: #0f172a;
  }

  .hg-app-footer-meta {
    font-size: 12px;
    color: #475569;
  }

  .hg-app-footer-right {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
  }

  .hg-app-footer-badge {
    display: inline-flex;
    align-items: center;
    padding: 4px 10px;
    border-radius: 999px;
    background: #dbeafe;
    color: #1d4ed8;
    font-size: 11px;
    font-weight: 800;
  }

  .hg-app-footer-copy {
    font-size: 12px;
    font-weight: 600;
    color: #1e3a8a;
  }

  @media (max-width: 720px) {
    .hg-app-footer-inner {
      flex-direction: column;
      align-items: flex-start;
    }
  }

  @media print {
    .hg-app-footer {
      display: none !important;
    }
  }
</style>
<!-- HG_FOOTER_END -->
    </main>
  </div>
  <script>
    (function () {
      const mainCol = document.querySelector('.main-col');
      if (!mainCol) return;
      mainCol.querySelectorAll('form br').forEach(br => br.remove());

      const first = mainCol.querySelector('.top-greet + div');
      if (first && !first.querySelector('form, table')) {
        const rawLines = (first.innerText || '')
          .split(/\r?\n/)
          .map(s => s.trim())
          .filter(Boolean);

        const kpis = [];
        for (let i = 0; i < rawLines.length - 1; i++) {
          if (/^Rp\s*/i.test(rawLines[i + 1])) {
            kpis.push({ label: rawLines[i], val: rawLines[i + 1] });
            i++;
          }
        }

        if (kpis.length >= 2) {
          const grid = document.createElement('div');
          grid.className = 'hg-kpi-grid';
          kpis.forEach((item, idx) => {
            const card = document.createElement('div');
            card.className = 'hg-kpi-card';
            const tag = idx === 3 ? 'REAL-TIME' : 'RINGKASAN';
            card.innerHTML =
              '<div class="hg-kpi-title">' + item.label + '</div>' +
              '<div class="hg-kpi-val">' + item.val + '</div>' +
              '<div class="hg-kpi-sub">' + tag + '</div>';
            grid.appendChild(card);
          });
          first.innerHTML = '';
          first.appendChild(grid);
        }
      }

      // Tambah visual bar biru halus pada baris perbandingan persentase jika ada teks "(xx%)"
      mainCol.querySelectorAll('div, p, li').forEach(el => {
        if (el.children.length === 0) {
          const txt = (el.textContent || '').trim();
          const m = txt.match(/\((\d+(?:[.,]\d+)?)%\)/);
          if (m && !el.nextElementSibling?.classList?.contains('hg-bar-track')) {
            const pct = Math.min(100, Math.max(4, parseFloat(m[1].replace(',', '.'))));
            const track = document.createElement('div');
            track.className = 'hg-bar-track';
            const fill = document.createElement('div');
            fill.className = 'hg-bar-fill';
            fill.style.width = pct + '%';
            track.appendChild(fill);
            el.insertAdjacentElement('afterend', track);
          }
        }
      });
    })();
  </script>
  @stack('scripts')


<!-- HG_MOBILE_NATIVE_UI_START -->
<style>
  /* Default: sembunyikan elemen khusus HP di layar laptop/desktop */
  #hgMobileTopBar,
  #hgMobileDrawerBackdrop,
  #hgMobileBottomNav {
    display: none;
  }

  /* KHUSUS LAYAR HP ANDROID & IPHONE (<= 920px) — DESKTOP TETAP 100% UTUH */
  @media (max-width: 920px) {
    html, body {
      max-width: 100vw !important;
      overflow-x: hidden !important;
      -webkit-tap-highlight-color: transparent;
      scroll-behavior: smooth;
    }

    body {
      padding-top: calc(62px + env(safe-area-inset-top, 0px)) !important;
      padding-bottom: calc(82px + env(safe-area-inset-bottom, 0px)) !important;
      background: linear-gradient(180deg, #e8f1ff 0%, #f4f7fc 40%, #eef4ff 100%) !important;
    }

    /* Sembunyikan sidebar desktop dari aliran layout & ubah jadi Slide-in Drawer */
    aside, .sidebar, [class*="sidebar"] {
      position: fixed !important;
      top: 0 !important;
      left: 0 !important;
      bottom: 0 !important;
      width: 278px !important;
      max-width: 82vw !important;
      height: 100dvh !important;
      z-index: 100050 !important;
      transform: translateX(-108%) !important;
      transition: transform 0.34s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.34s ease !important;
      overflow-y: auto !important;
      padding-top: calc(18px + env(safe-area-inset-top, 0px)) !important;
      padding-bottom: calc(28px + env(safe-area-inset-bottom, 0px)) !important;
      box-shadow: none !important;
      border-radius: 0 24px 24px 0 !important;
    }

    body.hg-drawer-open aside,
    body.hg-drawer-open .sidebar,
    body.hg-drawer-open [class*="sidebar"] {
      transform: translateX(0) !important;
      box-shadow: 24px 0 60px rgba(15, 23, 42, 0.32) !important;
    }

    /* Backdrop gelap blur saat drawer terbuka */
    #hgMobileDrawerBackdrop {
      display: block;
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.48);
      backdrop-filter: blur(4px);
      -webkit-backdrop-filter: blur(4px);
      z-index: 100040;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.28s ease;
    }

    body.hg-drawer-open #hgMobileDrawerBackdrop {
      opacity: 1;
      pointer-events: auto;
    }

    /* Header Sticky Atas Khusus HP */
    #hgMobileTopBar {
      display: flex !important;
      align-items: center;
      justify-content: space-between;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      height: calc(60px + env(safe-area-inset-top, 0px));
      padding: env(safe-area-inset-top, 0px) 14px 0 14px;
      background: rgba(255, 255, 255, 0.88);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      border-bottom: 1px solid rgba(37, 99, 235, 0.14);
      box-shadow: 0 6px 20px rgba(15, 23, 42, 0.06);
      z-index: 100030;
    }

    .hg-mob-left {
      display: flex;
      align-items: center;
      gap: 10px;
      min-width: 0;
    }

    .hg-mob-burger {
      width: 40px;
      height: 40px;
      border-radius: 12px;
      border: 1px solid rgba(37, 99, 235, 0.2);
      background: #eff6ff;
      color: #1d4ed8;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      flex-shrink: 0;
      transition: transform 0.15s ease, background 0.15s ease;
    }

    .hg-mob-burger:active {
      transform: scale(0.92);
      background: #dbeafe;
    }

    .hg-mob-brand {
      display: flex;
      align-items: center;
      gap: 9px;
      min-width: 0;
    }

    .hg-mob-brand img {
      width: 34px;
      height: 34px;
      border-radius: 10px;
      object-fit: cover;
      border: 1.5px solid #bfdbfe;
      flex-shrink: 0;
    }

    .hg-mob-brand-title {
      font-size: 14.5px;
      font-weight: 800;
      color: #0f172a;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .hg-mob-brand-sub {
      font-size: 10.5px;
      font-weight: 700;
      color: #2563eb;
      display: block;
    }

    .hg-mob-role-pill {
      padding: 4px 10px;
      border-radius: 999px;
      font-size: 10.5px;
      font-weight: 800;
      background: linear-gradient(135deg, #3b82f6, #2563eb);
      color: #ffffff;
      box-shadow: 0 4px 10px rgba(37, 99, 235, 0.24);
      flex-shrink: 0;
    }

    /* Konten utama melebar penuh 100% di HP tanpa margin-left sidebar */
    main, .main-content, .content-wrapper, [class*="content"] {
      margin-left: 0 !important;
      width: 100% !important;
      max-width: 100% !important;
      padding-left: 12px !important;
      padding-right: 12px !important;
      box-sizing: border-box !important;
    }

    /* Sembunyikan topbar tanggal desktop yang duplikat di HP */
    header.topbar, .topbar, .top-header {
      display: none !important;
    }

    /* Penyesuaian Grid Kartu Statistik & Katalog agar Rapi di Layar HP */
    [style*="grid-template-columns: repeat(4"],
    [style*="grid-template-columns:repeat(4"],
    [style*="grid-template-columns: repeat(3"],
    [style*="grid-template-columns:repeat(3"] {
      grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
      gap: 10px !important;
    }

    [style*="grid-template-columns: 1fr 1fr"],
    [style*="grid-template-columns:1fr 1fr"],
    [style*="grid-template-columns: 1fr 2fr"],
    [style*="grid-template-columns: 2fr 1fr"] {
      grid-template-columns: 1fr !important;
      gap: 12px !important;
    }

    /* Anti Auto-Zoom Safari iPhone saat fokus input (minimal 16px) */
    input[type="text"],
    input[type="email"],
    input[type="password"],
    input[type="number"],
    input[type="tel"],
    input[type="date"],
    select,
    textarea {
      font-size: 16px !important;
      max-width: 100% !important;
    }

    /* Semua tabel bisa digeser mulus ke samping dengan jari */
    table {
      display: block !important;
      width: 100% !important;
      overflow-x: auto !important;
      -webkit-overflow-scrolling: touch !important;
    }

    /* Animasi Masuk Kartu (Staggered Fade-Up) */
    @keyframes hgCardMobileIn {
      from {
        opacity: 0;
        transform: translateY(14px) scale(0.985);
      }
      to {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }

    main > div,
    .card,
    [style*="border-radius:20px"],
    [style*="border-radius: 20px"] {
      animation: hgCardMobileIn 0.42s cubic-bezier(0.16, 1, 0.3, 1) both;
      border-radius: 16px !important;
    }

    /* Efek Tactile Tap pada semua tombol */
    button, a.btn, [role="button"] {
      transition: transform 0.14s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.14s ease !important;
    }
    button:active, a.btn:active, [role="button"]:active {
      transform: scale(0.96) !important;
    }

    /* Bottom Navigation Bar Melayang (Gaya App Android & iPhone) */
    #hgMobileBottomNav {
      display: grid !important;
      grid-template-columns: repeat(4, 1fr);
      align-items: center;
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      height: calc(66px + env(safe-area-inset-bottom, 0px));
      padding: 6px 8px calc(6px + env(safe-area-inset-bottom, 0px)) 8px;
      background: rgba(255, 255, 255, 0.92);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border-top: 1px solid rgba(37, 99, 235, 0.15);
      box-shadow: 0 -8px 26px rgba(15, 23, 42, 0.08);
      z-index: 100035;
    }

    .hg-bnav-item {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 3px;
      text-decoration: none;
      color: #64748b;
      font-size: 10.5px;
      font-weight: 700;
      padding: 5px 4px;
      border-radius: 12px;
      transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .hg-bnav-item svg {
      width: 20px;
      height: 20px;
      transition: transform 0.22s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .hg-bnav-item.active {
      color: #2563eb;
      background: #eff6ff;
    }

    .hg-bnav-item.active svg {
      transform: translateY(-2px) scale(1.1);
      stroke: #2563eb;
    }
  }
</style>

@auth
@php
    $isPembinaMob = strtolower(auth()->user()->role ?? '') === 'pembina';
    $prefixMob = $isPembinaMob ? '/pembina' : '/admin';
@endphp

{{-- HEADER STICKY ATAS KHUSUS HP --}}
<div id="hgMobileTopBar">
  <div class="hg-mob-left">
    <button type="button" class="hg-mob-burger" onclick="hgToggleMobileDrawer()" aria-label="Buka Menu">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round">
        <line x1="3" y1="6" x2="21" y2="6"/>
        <line x1="3" y1="12" x2="21" y2="12"/>
        <line x1="3" y1="18" x2="21" y2="18"/>
      </svg>
    </button>
    <div class="hg-mob-brand">
      <img src="{{ asset('images/hunter-logo1.jpg') }}" alt="Logo" onerror="this.style.display='none'">
      <div>
        <div class="hg-mob-brand-title">Hunter Garage</div>
        <span class="hg-mob-brand-sub">Bengkel &amp; Sparepart</span>
      </div>
    </div>
  </div>
  <span class="hg-mob-role-pill">{{ strtoupper(auth()->user()->role ?? 'ADMIN') }}</span>
</div>

{{-- BACKDROP DRAWER --}}
<div id="hgMobileDrawerBackdrop" onclick="hgCloseMobileDrawer()"></div>

{{-- BOTTOM NAVIGATION BAR CEPAT KHUSUS HP --}}
<nav id="hgMobileBottomNav" aria-label="Navigasi Cepat HP">
  <a href="{{ url($prefixMob . '/dashboard') }}" class="hg-bnav-item {{ request()->is('*/dashboard') ? 'active' : '' }}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
      <rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/>
      <rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/>
    </svg>
    <span>Dashboard</span>
  </a>

  @if(!$isPembinaMob)
    <a href="{{ url('/admin/pos') }}" class="hg-bnav-item {{ request()->is('admin/pos*') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
      </svg>
      <span>POS Kasir</span>
    </a>
    <a href="{{ url('/admin/work-orders') }}" class="hg-bnav-item {{ request()->is('admin/work-orders*') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
        <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
      </svg>
      <span>Servis WO</span>
    </a>
  @else
    <a href="{{ url('/pembina/laporan') }}" class="hg-bnav-item {{ request()->is('pembina/laporan*') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
        <polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
      </svg>
      <span>Laporan</span>
    </a>
    <a href="{{ url('/pembina/akun') }}" class="hg-bnav-item {{ request()->is('pembina/akun*') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
      </svg>
      <span>Akun</span>
    </a>
  @endif

  <a href="{{ url($prefixMob . '/spareparts') }}" class="hg-bnav-item {{ request()->is('*/spareparts*') ? 'active' : '' }}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
      <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
      <polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/>
    </svg>
    <span>Sparepart</span>
  </a>
</nav>
@endauth

<script>
  function hgToggleMobileDrawer() {
    document.body.classList.toggle('hg-drawer-open');
  }
  function hgCloseMobileDrawer() {
    document.body.classList.remove('hg-drawer-open');
  }
  document.addEventListener('DOMContentLoaded', function () {
    // Tutup drawer otomatis saat salah satu link menu diklik di HP
    document.querySelectorAll('aside a, .sidebar a').forEach(function (link) {
      link.addEventListener('click', function () {
        if (window.innerWidth <= 920) {
          hgCloseMobileDrawer();
        }
      });
    });
  });
</script>
<!-- HG_MOBILE_NATIVE_UI_END -->
</body>
</html>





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
