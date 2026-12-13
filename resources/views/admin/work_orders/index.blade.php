@extends('layouts.app')
@section('title', 'Work Order / Servis')
@section('greeting', 'Manajemen Work Order & Servis Kendaraan')
@section('content')
    <div class="soft-card">
        <h3 style="margin:0 0 10px;font-size:15px;">Catat Kendaraan Masuk Servis</h3>
        <form method="POST" action="{{ route('admin.wo.store') }}">
            @csrf
            <div class="form-grid-2">
                <div class="field"><label>Plat Nomor</label><input type="text" name="plat_nomor" placeholder="DA 1234 AB" required></div>
                <div class="field"><label>Jenis / Tipe Kendaraan</label><input type="text" name="jenis_kendaraan" placeholder="Honda Vario 150" required></div>
                <div class="field">
                    <label>Pelanggan</label>
                    <select name="pelanggan_id">
                        <option value="">-- Umum / Baru --</option>
                        @foreach($pelanggans as $p)<option value="{{ $p->id }}">{{ $p->nama }}</option>@endforeach
                    </select>
                </div>
                <div class="field">
                    <label>Mekanik Bertugas</label>
                    <input type="text" name="mekanik_nama" list="hg-mekanik-list" placeholder="Ketik nama mekanik atau pilih dari daftar..." autocomplete="off">
<input type="hidden" name="mekanik_id" value="">
<datalist id="hg-mekanik-list">
@foreach($mekaniks as $m)<option value="id }}">{{ $m->nama }} ({{ $m->spesialisasi }})"></option>@endforeach
</datalist>
                </div>
            </div>
            <div class="field"><label>Keluhan / Permintaan Servis</label><textarea name="keluhan" rows="2"></textarea></div>
            <button type="submit" class="btn">Buat Work Order</button>
        </form>
    </div>

    <div class="soft-card">
        <form method="GET" action="{{ route('admin.wo.index') }}" style="display:flex;gap:10px;margin-bottom:12px;">
            <input type="text" name="plat" value="{{ $plat }}" placeholder="Cek riwayat servis berdasarkan plat nomor...">
            <button type="submit" class="btn" style="white-space:nowrap;">Cari Plat</button>
        </form>
        <div class="table-wrap">
            <table>
                <thead><tr><th>No WO</th><th>Plat Nomor</th><th>Kendaraan</th><th>Pelanggan</th><th>Mekanik</th><th>Keluhan</th><th>Status</th><th>Ubah Status</th></tr></thead>
                <tbody>
                    @forelse($workOrders as $wo)
                        <tr>
                            <td style="font-weight:600;">{{ $wo->no_wo }}</td>
                            <td style="font-weight:700;color:#2563eb;">{{ $wo->plat_nomor }}</td>
                            <td>{{ $wo->jenis_kendaraan }}</td>
                            <td>{{ $wo->nama_pelanggan ?? 'Umum' }}</td>
                            <td>{{ $wo->nama_mekanik ?? '-' }}</td>
                            <td>{{ $wo->keluhan ?? '-' }}</td>
                            <td><span class="badge">{{ strtoupper($wo->status) }}</span></td>
                            <td>
                                <form method="POST" action="{{ route('admin.wo.status', $wo->id) }}" style="display:flex;gap:6px;">
                                    @csrf @method('PATCH')
                                    <select name="status" style="padding:5px 8px;font-size:12px;">
                                        @foreach(['antre', 'dikerjakan', 'selesai', 'lunas'] as $st)
                                            <option value="{{ $st }}" {{ $wo->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-soft">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" style="color:#64748b;">Belum ada data Work Order.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>



{{-- HG_ADMIN_WORK_ORDERS_UPGRADE_V2 --}}
<style>
  .hg-wo-banner {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding-bottom: 16px;
    margin-bottom: 18px;
    border-bottom: 1px solid rgba(37, 99, 235, 0.14);
  }
  .hg-wo-banner h2 {
    margin: 0 0 4px 0 !important;
    font-size: 18px !important;
    font-weight: 800 !important;
    color: #0f172a !important;
  }
  .hg-wo-banner p {
    margin: 0 !important;
    font-size: 13px !important;
    color: #475569 !important;
  }
  .hg-wo-pill {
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

  .content-area .card,
  .main-content .card,
  section.card,
  div.card {
    background: #ffffff !important;
    border: 1px solid rgba(37, 99, 235, 0.16) !important;
    border-radius: 20px !important;
    padding: 24px 26px !important;
    box-shadow: 0 12px 28px rgba(30, 58, 138, 0.08) !important;
    margin-bottom: 22px !important;
  }

  .content-area label,
  .main-content label {
    display: block !important;
    font-size: 12.5px !important;
    font-weight: 700 !important;
    color: #1e3a8a !important;
    margin-bottom: 6px !important;
  }

  .content-area input[type="text"],
  .content-area input[type="number"],
  .content-area input[type="search"],
  .content-area select,
  .content-area textarea,
  .main-content input[type="text"],
  .main-content input[type="number"],
  .main-content input[type="search"],
  .main-content select,
  .main-content textarea {
    height: 40px !important;
    padding: 8px 13px !important;
    border-radius: 11px !important;
    border: 1px solid rgba(37, 99, 235, 0.26) !important;
    background: #ffffff !important;
    color: #0f172a !important;
    font-size: 13px !important;
    box-sizing: border-box !important;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
  }

  .content-area textarea,
  .main-content textarea {
    height: auto !important;
    min-height: 76px !important;
  }

  .content-area input:focus,
  .content-area select:focus,
  .content-area textarea:focus,
  .main-content input:focus,
  .main-content select:focus,
  .main-content textarea:focus {
    outline: none !important;
    border-color: #2563eb !important;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.16) !important;
  }

  .content-area button,
  .content-area .btn,
  .main-content button,
  .main-content .btn {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 6px;
    height: 40px !important;
    padding: 0 16px !important;
    border-radius: 11px !important;
    border: 1px solid rgba(37, 99, 235, 0.28) !important;
    background: #eff6ff !important;
    color: #1d4ed8 !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    cursor: pointer !important;
    transition: all 0.15s ease !important;
  }

  .content-area button:hover,
  .content-area .btn:hover,
  .main-content button:hover,
  .main-content .btn:hover {
    background: #dbeafe !important;
    transform: translateY(-1px);
  }

  .content-area button[type="submit"],
  .content-area .btn-primary,
  .main-content button[type="submit"],
  .main-content .btn-primary {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important;
    color: #ffffff !important;
    border: 0 !important;
    box-shadow: 0 8px 18px rgba(37, 99, 235, 0.26) !important;
  }

  .content-area table,
  .main-content table {
    width: 100% !important;
    border-collapse: collapse !important;
    border-radius: 14px !important;
    overflow: hidden !important;
    border: 1px solid rgba(37, 99, 235, 0.16) !important;
    background: #ffffff !important;
  }

  .content-area table thead th,
  .main-content table thead th {
    background: #eff6ff !important;
    color: #1e3a8a !important;
    font-size: 11.5px !important;
    font-weight: 800 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.03em;
    padding: 12px 14px !important;
    border-bottom: 1px solid rgba(37, 99, 235, 0.16) !important;
    text-align: left;
  }

  .content-area table tbody td,
  .main-content table tbody td {
    padding: 12px 14px !important;
    border-bottom: 1px solid rgba(37, 99, 235, 0.10) !important;
    font-size: 13px !important;
    color: #0f172a !important;
  }
</style>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const cards = document.querySelectorAll('.content-area .card, .main-content .card, div.card');
    if (cards[0] && !cards[0].querySelector('.hg-wo-banner')) {
      const oldTitle = cards[0].querySelector('h1, h2, h3');
      if (oldTitle) oldTitle.style.display = 'none';
      const b1 = document.createElement('div');
      b1.className = 'hg-wo-banner';
      b1.innerHTML = '<div><h2>Catat Kendaraan Masuk Servis</h2><p>Input data plat nomor, unit kendaraan, pelanggan, mekanik, dan keluhan servis Hunter Garage.</p></div><span class="hg-wo-pill">Work Order Baru</span>';
      cards[0].insertBefore(b1, cards[0].firstChild);
    }
    if (cards[1] && !cards[1].querySelector('.hg-wo-banner')) {
      const b2 = document.createElement('div');
      b2.className = 'hg-wo-banner';
      b2.innerHTML = '<div><h2>Daftar &amp; Riwayat Work Order</h2><p>Cari riwayat servis berdasarkan plat nomor dan pantau status pengerjaan mekanik.</p></div><span class="hg-wo-pill">Antrean Servis</span>';
      cards[1].insertBefore(b2, cards[1].firstChild);
    }
    document.querySelectorAll('button').forEach(function (btn) {
      if (/buat\s*work\s*order/i.test(btn.textContent || '')) {
        btn.style.background = 'linear-gradient(135deg, #3b82f6 0%, #2563eb 100%)';
        btn.style.color = '#ffffff';
        btn.style.border = '0';
        btn.style.width = '100%';
        btn.style.boxShadow = '0 8px 18px rgba(37, 99, 235, 0.26)';
      }
    });
  });
</script>


{{-- HG_WO_EXACT_UPGRADE --}}
<style>
  .hg-wo-card {
    display: block !important;
    width: 100% !important;
    max-width: 100% !important;
    background: #ffffff !important;
    border: 1px solid rgba(37, 99, 235, 0.16) !important;
    border-radius: 20px !important;
    padding: 24px 26px !important;
    box-shadow: 0 12px 28px rgba(30, 58, 138, 0.08) !important;
    margin-bottom: 22px !important;
    box-sizing: border-box !important;
  }
  .hg-wo-full-ancestor {
    display: block !important;
    width: 100% !important;
    max-width: 100% !important;
    flex: 1 1 100% !important;
    grid-column: 1 / -1 !important;
    box-sizing: border-box !important;
  }
  .hg-wo-head {
    display: flex !important;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding-bottom: 16px;
    margin-bottom: 20px;
    border-bottom: 1px solid rgba(37, 99, 235, 0.14);
    width: 100% !important;
  }
  .hg-wo-head h2 { margin: 0 0 4px 0 !important; font-size: 18px !important; font-weight: 800 !important; color: #0f172a !important; }
  .hg-wo-head p { margin: 0 !important; font-size: 13px !important; color: #475569 !important; }
  .hg-wo-badge {
    display: inline-flex; align-items: center; padding: 5px 14px; border-radius: 999px;
    background: #eff6ff; color: #1d4ed8; border: 1px solid rgba(37, 99, 235, 0.24);
    font-size: 12px; font-weight: 800;
  }
  .hg-wo-grid-2 {
    display: grid !important;
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    gap: 16px 22px !important;
    width: 100% !important;
    max-width: 100% !important;
  }
  .hg-wo-col-full { grid-column: 1 / -1 !important; width: 100% !important; }
  .hg-wo-field { width: 100% !important; }
  .hg-wo-field label { display: block !important; font-size: 12.5px !important; font-weight: 700 !important; color: #1e3a8a !important; margin-bottom: 6px !important; }
  .hg-wo-field input, .hg-wo-field select, .hg-wo-field textarea, .hg-wo-search-bar input {
    width: 100% !important; max-width: 100% !important; height: 41px !important; padding: 8px 13px !important;
    border-radius: 11px !important; border: 1px solid rgba(37, 99, 235, 0.26) !important;
    background: #ffffff !important; color: #0f172a !important; font-size: 13px !important; box-sizing: border-box !important;
  }
  .hg-wo-field textarea { height: 84px !important; resize: vertical !important; }
  .hg-wo-submit-btn {
    width: 100% !important; height: 43px !important; border-radius: 12px !important; border: 0 !important;
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important; color: #ffffff !important;
    font-size: 13.5px !important; font-weight: 800 !important; box-shadow: 0 8px 18px rgba(37, 99, 235, 0.26) !important; cursor: pointer !important;
  }
  .hg-wo-search-bar {
    display: grid !important;
    grid-template-columns: 1fr auto !important;
    gap: 12px !important;
    width: 100% !important;
    margin-bottom: 16px !important;
  }
  .hg-wo-search-btn {
    height: 41px !important; padding: 0 22px !important; border-radius: 11px !important;
    border: 1px solid rgba(37, 99, 235, 0.28) !important; background: #eff6ff !important;
    color: #1d4ed8 !important; font-size: 13px !important; font-weight: 700 !important; cursor: pointer !important; white-space: nowrap !important;
  }
  @media (max-width: 820px) { .hg-wo-grid-2 { grid-template-columns: 1fr !important; } }
</style>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const platInput = document.querySelector('input[placeholder*="DA 1234"], input[name*="plat"]');
    const form = platInput ? platInput.closest('form') : Array.from(document.querySelectorAll('form')).find(fm => !(fm.action || '').includes('logout'));
    if (!form) return;

    // Paksa semua pembungkus antara form dan kartu terluar menjadi lebar penuh 100%
    let card1 = form.parentElement;
    while (card1 && card1.parentElement && !card1.classList.contains('card') && card1.parentElement.tagName !== 'MAIN' && !card1.parentElement.classList.contains('content-area')) {
      card1.classList.add('hg-wo-full-ancestor');
      card1 = card1.parentElement;
    }
    if (!card1) card1 = form.parentElement;
    card1.classList.add('hg-wo-card');

    // Bersihkan header lama & pasang header utuh di paling atas card1
    card1.querySelectorAll('.hg-wo-head').forEach(el => el.remove());
    Array.from(card1.querySelectorAll('h1, h2, h3')).forEach(h => {
      if (/Catat Kendaraan Masuk Servis/i.test(h.textContent)) h.remove();
    });
    const head1 = document.createElement('div');
    head1.className = 'hg-wo-head';
    head1.innerHTML = '<div><h2>Catat Kendaraan Masuk Servis</h2><p>Input data plat nomor, kendaraan, pelanggan, mekanik, dan keluhan servis Hunter Garage.</p></div><span class="hg-wo-badge">Work Order Baru</span>';
    card1.prepend(head1);

    // Susun grid 2 kolom penuh pada form
    form.classList.add('hg-wo-full-ancestor');
    const hiddenInputs = Array.from(form.querySelectorAll('input[type="hidden"]'));
    const controls = Array.from(form.querySelectorAll('input:not([type="hidden"]), select, textarea'));
    const submitBtn = form.querySelector('button[type="submit"], button');

    const pairs = controls.map(ctrl => {
      let lbl = ctrl.id ? form.querySelector('label[for="' + ctrl.id + '"]') : null;
      if (!lbl && ctrl.previousElementSibling && ctrl.previousElementSibling.tagName === 'LABEL') lbl = ctrl.previousElementSibling;
      if (!lbl && ctrl.parentElement) lbl = ctrl.parentElement.querySelector('label');
      return { lbl, ctrl };
    });

    const grid = document.createElement('div');
    grid.className = 'hg-wo-grid-2';
    pairs.forEach(({ lbl, ctrl }) => {
      const box = document.createElement('div');
      box.className = 'hg-wo-field';
      const labelText = lbl ? lbl.textContent.trim() : '';
      if (ctrl.tagName === 'TEXTAREA' || /keluhan/i.test(labelText)) box.classList.add('hg-wo-col-full');
      if (lbl) box.appendChild(lbl);
      box.appendChild(ctrl);
      grid.appendChild(box);
    });
    if (submitBtn) {
      const btnWrap = document.createElement('div');
      btnWrap.className = 'hg-wo-col-full';
      submitBtn.className = 'hg-wo-submit-btn';
      btnWrap.appendChild(submitBtn);
      grid.appendChild(btnWrap);
    }
    form.innerHTML = '';
    hiddenInputs.forEach(h => form.appendChild(h));
    form.appendChild(grid);

    // Kartu kedua: naik sampai pembungkus yang memuat search bar & tabel, lalu taruh header di paling atas
    const searchInput = document.querySelector('input[placeholder*="plat nomor"]');
    const table = document.querySelector('table');
    if (searchInput && table) {
      let card2 = searchInput.parentElement;
      while (card2 && !card2.contains(table)) {
        card2 = card2.parentElement;
      }
      if (card2 && card2 !== card1) {
        card2.classList.add('hg-wo-card');
        document.querySelectorAll('.hg-wo-head').forEach(el => {
          if (el !== head1) el.remove();
        });
        const head2 = document.createElement('div');
        head2.className = 'hg-wo-head';
        head2.innerHTML = '<div><h2>Daftar &amp; Riwayat Work Order</h2><p>Cari riwayat servis berdasarkan plat nomor dan perbarui status pengerjaan unit.</p></div><span class="hg-wo-badge">Antrean Servis</span>';
        card2.prepend(head2);

        const sForm = searchInput.closest('form') || searchInput.parentElement;
        if (sForm) {
          sForm.classList.add('hg-wo-search-bar');
          const sBtn = sForm.querySelector('button');
          if (sBtn) sBtn.className = 'hg-wo-search-btn';
        }
      }
    }
  });
</script>
{{-- END_HG_WO_EXACT_UPGRADE --}}
{{-- HG_WO_PEMBINA_SYNC --}}
<style>
  .hg-wo-card { padding-top: 24px !important; }
  .hg-wo-head {
    display: flex !important; flex-wrap: wrap !important; align-items: center !important;
    justify-content: space-between !important; gap: 12px !important; padding-bottom: 16px !important;
    margin-bottom: 20px !important; border-bottom: 1px solid rgba(37, 99, 235, 0.14) !important;
  }
  .hg-wo-sync-pill {
    display: inline-flex; align-items: center; gap: 6px; padding: 5px 13px; border-radius: 999px;
    background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; font-size: 12px; font-weight: 800;
  }
  .hg-wo-kasir-link {
    display: inline-flex; align-items: center; padding: 4px 10px; border-radius: 8px;
    background: #eff6ff; color: #1d4ed8; border: 1px solid rgba(37, 99, 235, 0.24);
    font-size: 11.5px; font-weight: 700; text-decoration: none; margin-left: 6px;
  }
  .hg-wo-kasir-link:hover { background: #dbeafe; }
</style>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    // Pastikan label Plat Nomor & Jenis / Tipe Kendaraan tampil jelas di atas inputnya
    const platInp = document.querySelector('input[placeholder*="DA 1234"], input[name*="plat"]');
    const jenisInp = document.querySelector('input[placeholder*="Honda"], input[name*="jenis"], input[name*="kendaraan"]');
    [
      { el: platInp, text: 'Plat Nomor' },
      { el: jenisInp, text: 'Jenis / Tipe Kendaraan' }
    ].forEach(item => {
      if (item.el && item.el.parentElement && !item.el.parentElement.querySelector('label')) {
        const lbl = document.createElement('label');
        lbl.textContent = item.text;
        item.el.parentElement.prepend(lbl);
      }
    });

    // Ubah badge kartu menjadi indikator Auto-Sync ke Pembina
    document.querySelectorAll('.hg-wo-badge').forEach((b, idx) => {
      b.className = 'hg-wo-sync-pill';
      b.textContent = idx === 0 ? 'Auto-Sync ke Pembina' : 'Tersinkron Real-Time';
    });

    // Pada baris tabel WO yang statusnya SELESAI, tambahkan tombol cepat "Input Biaya / Jasa" ke halaman Kasir/Operasional
    document.querySelectorAll('table tbody tr').forEach(tr => {
      const text = tr.textContent || '';
      const cells = tr.querySelectorAll('td');
      if (cells.length >= 7 && /SELESAI/i.test(text)) {
        const lastCell = cells[cells.length - 1];
        if (!lastCell.querySelector('.hg-wo-kasir-link')) {
          const link = document.createElement('a');
          link.href = '/admin/kasir';
          link.className = 'hg-wo-kasir-link';
          link.textContent = 'Catat Biaya →';
          lastCell.appendChild(link);
        }
      }
    });
  });
</script>
{{-- END_HG_WO_PEMBINA_SYNC --}}
@endsection
