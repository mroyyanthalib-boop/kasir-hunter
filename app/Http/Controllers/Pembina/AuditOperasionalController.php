<?php

namespace App\Http\Controllers\Pembina;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuditOperasionalController extends Controller
{
        public function auditStok(\Illuminate\Http\Request $request)
    {
        $spTable = null;
        foreach (['spareparts', 'produks', 'barangs'] as $t) {
            if (\Illuminate\Support\Facades\Schema::hasTable($t)) {
                $spTable = $t;
                break;
            }
        }

        $spareparts = $spTable
            ? \Illuminate\Support\Facades\DB::table($spTable)->orderBy('id')->get()
            : collect();

        $spMap = [];
        foreach ($spareparts as $sp) {
            $sku = $sp->kode_sku ?? ($sp->sku ?? '-');
            $nama = $sp->nama_sparepart ?? ($sp->nama ?? 'Sparepart');
            $spMap[$sp->id] = "[{$sku}] {$nama}";
        }

        $mutasiRows = collect();

        if (\Illuminate\Support\Facades\Schema::hasTable('stock_opnames')) {
            $opnames = \Illuminate\Support\Facades\DB::table('stock_opnames')
                ->orderByDesc('id')
                ->limit(100)
                ->get();

            foreach ($opnames as $op) {
                $spId = $op->sparepart_id ?? ($op->produk_id ?? ($op->barang_id ?? null));
                $selisih = (int) ($op->selisih ?? 0);
                $perubahan = $op->perubahan ?? (($selisih >= 0 ? '+' : '') . $selisih);
                $sebelum = $op->stok_sebelum ?? ($op->stok_sistem ?? ($op->stok_awal ?? '-'));
                $sesudah = $op->stok_sesudah ?? ($op->stok ?? ($op->stok_akhir ?? '-'));
                $catatan = $op->alasan ?? ($op->alasan_selisih ?? ($op->catatan ?? ($op->keterangan ?? '-')));
                $waktu = $op->created_at ?? ($op->tanggal_opname ?? ($op->tanggal ?? '-'));

                $mutasiRows->push((object) [
                    'created_at' => $waktu,
                    'sku_barang' => $spMap[$spId] ?? ("Sparepart #" . ($spId ?? '-')),
                    'jenis' => strtoupper((string) ($op->jenis ?? ($op->tipe ?? 'OPNAME'))),
                    'perubahan' => $perubahan,
                    'stok_sebelum' => $sebelum,
                    'stok_sesudah' => $sesudah,
                    'referensi' => $op->referensi ?? ('OPN-' . ($op->id ?? '')),
                    'petugas' => $op->petugas ?? 'Pembina',
                    'catatan' => $catatan,
                ]);
            }
        }

        foreach (['kartu_stoks', 'mutasi_stoks'] as $mTbl) {
            if (\Illuminate\Support\Facades\Schema::hasTable($mTbl)) {
                $rows = \Illuminate\Support\Facades\DB::table($mTbl)->orderByDesc('id')->limit(100)->get();
                foreach ($rows as $r) {
                    $spId = $r->sparepart_id ?? ($r->produk_id ?? ($r->barang_id ?? null));
                    $mutasiRows->push((object) [
                        'created_at' => $r->created_at ?? ($r->tanggal ?? '-'),
                        'sku_barang' => $r->sku_barang ?? ($spMap[$spId] ?? ("Sparepart #" . ($spId ?? '-'))),
                        'jenis' => strtoupper((string) ($r->jenis ?? ($r->tipe ?? 'MUTASI'))),
                        'perubahan' => $r->perubahan ?? ($r->jumlah ?? ($r->selisih ?? 0)),
                        'stok_sebelum' => $r->stok_sebelum ?? ($r->sebelum ?? '-'),
                        'stok_sesudah' => $r->stok_sesudah ?? ($r->sesudah ?? '-'),
                        'referensi' => $r->referensi ?? '-',
                        'petugas' => $r->petugas ?? 'Pembina',
                        'catatan' => $r->catatan ?? ($r->keterangan ?? '-'),
                    ]);
                }
                break;
            }
        }

        $mutasis = $mutasiRows;
        $kartuStok = $mutasiRows;
        $logs = $mutasiRows;

        return view('pembina.audit.index', compact('spareparts', 'mutasis', 'kartuStok', 'logs'));
    }

        public function storeOpname(\Illuminate\Http\Request $request)
    {
        $stokLamaOpname = (int) \Illuminate\Support\Facades\DB::table('spareparts')->where('id', request('sparepart_id'))->value('stok');
        $stokBaruOpname = (int) request('stok_fisik');
        try {
            $rawId = $request->input('sparepart_id') ?? $request->input('id') ?? $request->input('barang_id') ?? $request->input('sparepart');
            $stokFisik = $request->input('stok_fisik') ?? $request->input('stok') ?? $request->input('jumlah_fisik');
            $alasan = trim((string) ($request->input('alasan') ?? $request->input('alasan_selisih') ?? $request->input('catatan') ?? 'Penyesuaian stok opname'));

            if (!is_numeric($stokFisik) || (int) $stokFisik < 0) {
                return redirect((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'audit-stok')->with('error', 'Stok fisik wajib diisi berupa angka 0 atau lebih.')->withInput();
            }

            $sparepartTable = \Illuminate\Support\Facades\Schema::hasTable('spareparts') ? 'spareparts' : (\Illuminate\Support\Facades\Schema::hasTable('sparepart') ? 'sparepart' : null);
            if (!$sparepartTable) {
                return redirect((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'audit-stok')->with('error', 'Tabel sparepart tidak ditemukan.');
            }

            $cols = \Illuminate\Support\Facades\Schema::getColumnListing($sparepartTable);
            $stokCol = in_array('stok', $cols) ? 'stok' : (in_array('jumlah_stok', $cols) ? 'jumlah_stok' : (in_array('qty', $cols) ? 'qty' : null));
            $skuCol = in_array('kode_sku', $cols) ? 'kode_sku' : (in_array('sku', $cols) ? 'sku' : null);
            $namaCol = in_array('nama_sparepart', $cols) ? 'nama_sparepart' : (in_array('nama', $cols) ? 'nama' : null);

            $item = null;
            if (is_numeric($rawId)) {
                $item = \Illuminate\Support\Facades\DB::table($sparepartTable)->where('id', (int) $rawId)->first();
            }
            if (!$item && is_string($rawId) && trim($rawId) !== '') {
                $str = trim($rawId);
                if (preg_match('/^\[([^\]]+)\]/', $str, $skuMatch) && $skuCol) {
                    $item = \Illuminate\Support\Facades\DB::table($sparepartTable)->where($skuCol, trim($skuMatch[1]))->first();
                }
                if (!$item && $namaCol) {
                    $cleanNama = trim(preg_replace('/^\[[^\]]+\]\s*/', '', $str));
                    $item = \Illuminate\Support\Facades\DB::table($sparepartTable)->whereRaw('LOWER(' . $namaCol . ') = ?', [strtolower($cleanNama)])->first();
                    if (!$item) {
                        $item = \Illuminate\Support\Facades\DB::table($sparepartTable)->where($namaCol, 'like', '%' . $cleanNama . '%')->first();
                    }
                }
            }

            if (!$item) {
                return redirect((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'audit-stok')->with('error', 'Sparepart tidak ditemukan. Pilih sparepart yang valid dari daftar.')->withInput();
            }

            $stokLama = $stokCol ? (int) ($item->{$stokCol} ?? 0) : 0;
            $stokBaru = (int) $stokFisik;
            $selisih = $stokBaru - $stokLama;

            if ($stokCol) {
                $upd = [$stokCol => $stokBaru];
                if (in_array('updated_at', $cols)) {
                    $upd['updated_at'] = now();
                }
                \Illuminate\Support\Facades\DB::table($sparepartTable)->where('id', $item->id)->update($upd);
            }

            $mutasiTable = \Illuminate\Support\Facades\Schema::hasTable('kartu_stoks') ? 'kartu_stoks' : (\Illuminate\Support\Facades\Schema::hasTable('mutasi_stoks') ? 'mutasi_stoks' : (\Illuminate\Support\Facades\Schema::hasTable('stock_opnames') ? 'stock_opnames' : null));
            if ($mutasiTable) {
                $mCols = \Illuminate\Support\Facades\Schema::getColumnListing($mutasiTable);
                $stokAwal = (int) ($sp->stok ?? 0);
        $stokAkhir = (int) $request->stok_fisik;
        $mData = [];
        foreach (['stok_sebelum', 'stok_awal', 'stok_sistem'] as $k1) { if (in_array($k1, $mCols)) $mData[$k1] = $stokAwal; }
        foreach (['stok_sesudah', 'stok_akhir', 'stok_fisik'] as $k2) { if (in_array($k2, $mCols)) $mData[$k2] = $stokAkhir; }
                $user = $request->user() ?? auth()->user();

                if (in_array('sparepart_id', $mCols)) $mData['sparepart_id'] = $item->id;
                if (in_array('sku', $mCols) && $skuCol) $mData['sku'] = $item->{$skuCol};
                if (in_array('kode_sku', $mCols) && $skuCol) $mData['kode_sku'] = $item->{$skuCol};
                if (in_array('nama_barang', $mCols) && $namaCol) $mData['nama_barang'] = $item->{$namaCol};
                if (in_array('nama_sparepart', $mCols) && $namaCol) $mData['nama_sparepart'] = $item->{$namaCol};
                if (in_array('jenis', $mCols)) $mData['jenis'] = 'OPNAME';
                if (in_array('tipe', $mCols)) $mData['tipe'] = 'OPNAME';
                if (in_array('perubahan', $mCols)) $mData['perubahan'] = $selisih;
                if (in_array('selisih', $mCols)) $mData['selisih'] = $selisih;
                if (in_array('stok_sebelum', $mCols)) $mData['stok_sebelum'] = $stokLama;
                if (in_array('sebelum', $mCols)) $mData['sebelum'] = $stokLama;
                if (in_array('stok_sesudah', $mCols)) $mData['stok_sesudah'] = $stokBaru;
                if (in_array('sesudah', $mCols)) $mData['sesudah'] = $stokBaru;
                if (in_array('catatan', $mCols)) $mData['catatan'] = $alasan;
                if (in_array('alasan', $mCols)) $mData['alasan'] = $alasan;
        if (!isset($opData['stok_sistem'])) { $stokNow = (int) \Illuminate\Support\Facades\DB::table('spareparts')->where('id', request('sparepart_id'))->value('stok'); }
                if (in_array('keterangan', $mCols)) $mData['keterangan'] = $alasan;
                if (in_array('petugas', $mCols)) $mData['petugas'] = $user->name ?? 'Pembina';
                if (in_array('created_at', $mCols)) $mData['created_at'] = now();
                if (in_array('updated_at', $mCols)) $mData['updated_at'] = now();

                if (!empty($mData)) {
                    \Illuminate\Support\Facades\DB::table($mutasiTable)->insert(array_merge(['tanggal_opname' => now()->toDateString(), 'stok_sistem' => (int) ($stokLamaOpname ?? 0), 'stok_fisik' => (int) ($request->stok_fisik ?? 0)], (array) $mData));
                }
            }

            return redirect((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'audit-stok')->with('success', 'Stock opname berhasil disimpan.');
        } catch (\Throwable $e) {
            return redirect((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'audit-stok')->with('error', 'Gagal menyimpan stock opname: ' . $e->getMessage())->withInput();
        }
    }

    public function pengeluaran()
    {
        $items = \Illuminate\Support\Facades\DB::table('pengeluaran_operasionals')
            ->leftJoin('users', 'pengeluaran_operasionals.user_id', '=', 'users.id')
            ->select('pengeluaran_operasionals.*', 'users.name as petugas')
            ->orderByDesc('tanggal')->orderByDesc('id')->get();
        return view('pembina.pengeluaran.index', compact('items'));
    }

    public function storePengeluaran(Request $request)
    {
        $v = $request->validate([
            'tanggal'    => ['required', 'date'],
            'kategori'   => ['required', 'string', 'max:80'],
            'nominal'    => ['required', 'integer', 'min:1'],
            'keterangan' => ['nullable', 'string'],
        ]);
        \Illuminate\Support\Facades\DB::table('pengeluaran_operasionals')->insert($v + ['user_id' => auth()->id(), 'created_at' => now(), 'updated_at' => now()]);
        return back()->with('success', 'Pengeluaran operasional dicatat.');
    }

    public function destroyPengeluaran(int $id)
    {
        \Illuminate\Support\Facades\DB::table('pengeluaran_operasionals')->where('id', $id)->delete();
        return back()->with('success', 'Data pengeluaran dihapus.');
    }

    public function laporan(Request $request)
    {
        $dari = $request->input('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->input('sampai', now()->toDateString());

        $penjualan = \Illuminate\Support\Facades\DB::table('transaksis')
            ->leftJoin('pelanggans', 'transaksis.pelanggan_id', '=', 'pelanggans.id')
            ->select('transaksis.*', 'pelanggans.nama as nama_pelanggan')
            ->whereDate('transaksis.created_at', '>=', $dari)
            ->whereDate('transaksis.created_at', '<=', $sampai)
            ->orderByDesc('transaksis.id')->get();

        $fastMoving = \Illuminate\Support\Facades\DB::table('transaksi_spareparts')
            ->join('spareparts', 'transaksi_spareparts.sparepart_id', '=', 'spareparts.id')
            ->join('transaksis', 'transaksi_spareparts.transaksi_id', '=', 'transaksis.id')
            ->whereDate('transaksis.created_at', '>=', $dari)
            ->whereDate('transaksis.created_at', '<=', $sampai)
            ->selectRaw('spareparts.kode_sku, spareparts.nama_sparepart, SUM(transaksi_spareparts.qty) as total_qty, SUM(transaksi_spareparts.subtotal) as total_omzet')
            ->groupBy('spareparts.id', 'spareparts.kode_sku', 'spareparts.nama_sparepart')
            ->orderByDesc('total_qty')->get();

        $kinerjaMekanik = \Illuminate\Support\Facades\DB::table('mekaniks')
            ->leftJoin('work_orders', function ($join) use ($dari, $sampai) {
                $join->on('mekaniks.id', '=', 'work_orders.mekanik_id')
                    ->where('work_orders.status', '=', 'lunas')
                    ->whereDate('work_orders.updated_at', '>=', $dari)
                    ->whereDate('work_orders.updated_at', '<=', $sampai);
            })
            ->selectRaw('mekaniks.nama, mekaniks.spesialisasi, mekaniks.komisi_per_servis, COUNT(work_orders.id) as jumlah_servis')
            ->groupBy('mekaniks.id', 'mekaniks.nama', 'mekaniks.spesialisasi', 'mekaniks.komisi_per_servis')
            ->get();

        $operasional = (int) \Illuminate\Support\Facades\DB::table('pengeluaran_operasionals')
            ->whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai)
            ->sum('nominal');

        return view('pembina.laporan.index', compact('dari', 'sampai', 'penjualan', 'fastMoving', 'kinerjaMekanik', 'operasional'));
    }

        public function exportCsv(\Illuminate\Http\Request $request)
    {
        $dari = $request->input('dari_tanggal', $request->input('dari', now()->startOfMonth()->toDateString()));
        $sampai = $request->input('sampai_tanggal', $request->input('sampai', now()->toDateString()));

        $pengeluarans = \Illuminate\Support\Facades\Schema::hasTable('pengeluaran_operasionals')
            ? \Illuminate\Support\Facades\DB::table('pengeluaran_operasionals')
                ->whereDate('tanggal', '>=', $dari)
                ->whereDate('tanggal', '<=', $sampai)
                ->orderByDesc('tanggal')
                ->get()
            : collect();

        $totalOperasional = (float) $pengeluarans->sum(fn($r) => (float) ($r->nominal ?? ($r->jumlah ?? 0)));

        $mekaniks = \Illuminate\Support\Facades\Schema::hasTable('mekaniks')
            ? \Illuminate\Support\Facades\DB::table('mekaniks')->orderBy('id')->get()
            : collect();

        $fileName = 'laporan-hunter-garage-' . $dari . '-sd-' . $sampai . '.csv';

        return response()->streamDownload(function () use ($dari, $sampai, $totalOperasional, $pengeluarans, $mekaniks) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['LAPORAN KEUANGAN & PERFORMA BENGKEL']);
            fputcsv($out, ['Bengkel Hunter Garage & Hunter Shop']);
            fputcsv($out, ['Alamat', 'Jl. Taruna Praja Raya, Banjarbaru Utara']);
            fputcsv($out, ['Periode', $dari . ' s/d ' . $sampai]);
            fputcsv($out, []);

            fputcsv($out, ['RINGKASAN KEUANGAN']);
            fputcsv($out, ['Komponen', 'Nominal (Rp)']);
            fputcsv($out, ['Omzet Periode', 0]);
            fputcsv($out, ['Laba Kotor', 0]);
            fputcsv($out, ['Operasional', $totalOperasional]);
            fputcsv($out, ['Laba Bersih', 0 - $totalOperasional]);
            fputcsv($out, []);

            fputcsv($out, ['RINCIAN PENGELUARAN OPERASIONAL']);
            fputcsv($out, ['Tanggal', 'Kategori', 'Nominal (Rp)', 'Keterangan', 'Petugas']);
            if (count($pengeluarans) > 0) {
                foreach ($pengeluarans as $p) {
                    fputcsv($out, [
                        $p->tanggal ?? '-',
                        $p->kategori ?? ($p->kategori_biaya ?? 'Operasional'),
                        (float) ($p->nominal ?? ($p->jumlah ?? 0)),
                        $p->keterangan ?? ($p->catatan ?? '-'),
                        $p->petugas ?? 'Pembina',
                    ]);
                }
            } else {
                fputcsv($out, ['-', '-', 0, 'Belum ada pengeluaran pada periode ini', '-']);
            }
            fputcsv($out, []);

            fputcsv($out, ['BARANG TERLARIS (FAST MOVING)']);
            fputcsv($out, ['SKU', 'Sparepart', 'Terjual', 'Omzet (Rp)']);
            fputcsv($out, ['-', 'Belum ada data penjualan', 0, 0]);
            fputcsv($out, []);

            fputcsv($out, ['REKAP KINERJA & KOMISI MEKANIK']);
            fputcsv($out, ['Mekanik', 'Spesialisasi', 'Servis Lunas', 'Estimasi Komisi (Rp)']);
            if (count($mekaniks) > 0) {
                foreach ($mekaniks as $m) {
                    fputcsv($out, [
                        $m->nama ?? ($m->nama_mekanik ?? '-'),
                        $m->spesialisasi ?? ($m->keahlian ?? '-'),
                        0,
                        0,
                    ]);
                }
            } else {
                fputcsv($out, ['Belum ada data mekanik', '-', 0, 0]);
            }

            fclose($out);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function akun()
    {
        $admins = User::where('role', 'admin')->orderByDesc('id')->get();
        return view('pembina.akun.index', compact('admins'));
    }

    public function storeAkun(Request $request)
    {
        $v = $request->validate([
            'name'     => ['required', 'string', 'max:120'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
        ]);
        User::create([
            'name'      => $v['name'],
            'email'     => $v['email'],
            'password'  => Hash::make($v['password']),
            'role'      => 'admin',
            'is_active' => true,
        ]);
        return back()->with('success', 'Akun Admin baru berhasil dibuat.');
    }

        public function toggleAkun(\Illuminate\Http\Request $request, $id)
    {
        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('users')) {
                return redirect((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'akun')->with('error', 'Tabel users tidak ditemukan.');
            }

            $user = \Illuminate\Support\Facades\DB::table('users')->where('id', $id)->first();
            if (!$user) {
                return redirect((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'akun')->with('error', 'Akun admin tidak ditemukan.');
            }

            $cols = \Illuminate\Support\Facades\Schema::getColumnListing('users');

            $currentlyActive = true;
            if (in_array('is_active', $cols) && !is_null($user->is_active)) {
                $currentlyActive = (int) $user->is_active === 1 || $user->is_active === true || (string) $user->is_active === '1';
            } elseif (in_array('aktif', $cols) && !is_null($user->aktif)) {
                $currentlyActive = (int) $user->aktif === 1 || $user->aktif === true || (string) $user->aktif === '1';
            } elseif (in_array('status', $cols) && !is_null($user->status)) {
                $st = strtolower(trim((string) $user->status));
                $currentlyActive = !in_array($st, ['nonaktif', 'inactive', '0', 'false', 'disabled']);
            }

            $nextActive = !$currentlyActive;
            $updateData = [];

            if (in_array('is_active', $cols)) {
                $updateData['is_active'] = $nextActive ? 1 : 0;
            }
            if (in_array('aktif', $cols)) {
                $updateData['aktif'] = $nextActive ? 1 : 0;
            }
            if (in_array('status', $cols)) {
                $updateData['status'] = $nextActive ? 'aktif' : 'nonaktif';
            }
            if (in_array('updated_at', $cols)) {
                $updateData['updated_at'] = now();
            }

            if (!empty($updateData)) {
                \Illuminate\Support\Facades\DB::table('users')->where('id', $id)->update($updateData);
            }

            $label = $nextActive ? 'diaktifkan' : 'dinonaktifkan';
            return redirect((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'akun')->with('success', "Akun {$user->name} berhasil {$label}.");
        } catch (\Throwable $e) {
            return redirect((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'akun')->with('error', 'Gagal memperbarui status akun: ' . $e->getMessage());
        }
    }

    public function kategoriPemasukan(\Illuminate\Http\Request $request)
    {
        $kategoriPemasukans = \Illuminate\Support\Facades\Schema::hasTable('kategori_pemasukans')
            ? \Illuminate\Support\Facades\DB::table('kategori_pemasukans')->orderBy('id')->get()
            : collect();

        return view('pembina.kategori_pemasukan', compact('kategoriPemasukans'));
    }

    public function storeKategoriPemasukan(\Illuminate\Http\Request $request)
    {
        try {
            $request->validate([
                'nama' => 'required|string|max:120',
                'keterangan' => 'nullable|string|max:255',
            ]);

            $nama = trim($request->nama);
            $exists = \Illuminate\Support\Facades\DB::table('kategori_pemasukans')
                ->whereRaw('LOWER(nama) = ?', [strtolower($nama)])
                ->exists();

            if ($exists) {
                return redirect((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'kategori-pemasukan')->with('error', 'Kategori pemasukan tersebut sudah ada.');
            }

            \Illuminate\Support\Facades\DB::table('kategori_pemasukans')->insert([
                'nama' => $nama,
                'keterangan' => $request->keterangan ? trim($request->keterangan) : null,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'kategori-pemasukan')->with('success', 'Kategori pemasukan berhasil ditambahkan.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'kategori-pemasukan')->withErrors($e->validator)->withInput();
        } catch (\Throwable $e) {
            return redirect((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'kategori-pemasukan')->with('error', 'Gagal menyimpan kategori pemasukan: ' . $e->getMessage());
        }
    }

    public function destroyKategoriPemasukan($id)
    {
        try {
            \Illuminate\Support\Facades\DB::table('kategori_pemasukans')->where('id', $id)->delete();
            return redirect((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'kategori-pemasukan')->with('success', 'Kategori pemasukan berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'kategori-pemasukan')->with('error', 'Gagal menghapus kategori pemasukan: ' . $e->getMessage());
        }
    }

    public function pemasukan(\Illuminate\Http\Request $request)
    {
        $kategoris = \Illuminate\Support\Facades\Schema::hasTable('kategori_pemasukans')
            ? \Illuminate\Support\Facades\DB::table('kategori_pemasukans')->orderBy('id')->get()
            : collect();

        $pemasukans = \Illuminate\Support\Facades\Schema::hasTable('pemasukans')
            ? \Illuminate\Support\Facades\DB::table('pemasukans')->orderByDesc('tanggal')->orderByDesc('id')->get()
            : collect();

        return view('pembina.pemasukan', compact('kategoris', 'pemasukans'));
    }

    public function storePemasukan(\Illuminate\Http\Request $request)
    {
        try {
            $request->validate([
                'tanggal' => 'required|date',
                'kategori' => 'required|string|max:120',
                'nominal' => 'required|numeric|min:0',
                'keterangan' => 'nullable|string|max:255',
            ]);

            $user = $request->user() ?? auth()->user();

            \Illuminate\Support\Facades\DB::table('pemasukans')->insert([
                'tanggal' => $request->tanggal,
                'kategori' => trim($request->kategori),
                'nominal' => (float) $request->nominal,
                'keterangan' => $request->keterangan ? trim($request->keterangan) : '-',
                'petugas' => $user->name ?? 'Pembina Hunter Garage',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'pemasukan')->with('success', 'Pemasukan berhasil disimpan.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'pemasukan')->withErrors($e->validator)->withInput();
        } catch (\Throwable $e) {
            return redirect((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'pemasukan')->with('error', 'Gagal menyimpan pemasukan: ' . $e->getMessage());
        }
    }

    public function destroyPemasukan($id)
    {
        try {
            \Illuminate\Support\Facades\DB::table('pemasukans')->where('id', $id)->delete();
            return redirect((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'pemasukan')->with('success', 'Data pemasukan berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'pemasukan')->with('error', 'Gagal menghapus pemasukan: ' . $e->getMessage());
        }
    }
}
