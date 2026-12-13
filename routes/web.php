<?php

// HG_AUDIT_STOK_POST_TOP
Route::post('/pembina/audit-stok', [\App\Http\Controllers\Pembina\MasterDataController::class, 'storeOpname'])->middleware('auth');
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\KasirPosController;
use App\Http\Controllers\Admin\PelangganMekanikController;
use App\Http\Controllers\Admin\StokMasukController;
use App\Http\Controllers\Admin\WorkOrderController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\Pembina\AuditOperasionalController;
use App\Http\Controllers\Pembina\MasterDataController;
use App\Http\Controllers\Pembina\PembinaDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }
    return auth()->user()->role === 'pembina'
        ? redirect()->route('pembina.dashboard')
        : redirect()->route('admin.dashboard');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/kasir', [KasirPosController::class, 'index'])->name('kasir.index');
    Route::post('/kasir', [KasirPosController::class, 'store'])->name('kasir.store');
    Route::get('/kasir/{id}/struk', [KasirPosController::class, 'struk'])->name('kasir.struk');
    Route::get('/work-orders', [WorkOrderController::class, 'index'])->name('wo.index');
    Route::post('/work-orders', [WorkOrderController::class, 'store'])->name('wo.store');
    Route::patch('/work-orders/{id}/status', [WorkOrderController::class, 'updateStatus'])->name('wo.status');
    Route::get('/stok-masuk', [StokMasukController::class, 'index'])->name('stok_masuk.index');
    Route::post('/stok-masuk', [StokMasukController::class, 'store'])->name('stok_masuk.store');
    Route::get('/pelanggan-mekanik', [PelangganMekanikController::class, 'index'])->name('pm.index');
    Route::post('/pelanggans', [PelangganMekanikController::class, 'storePelanggan'])->name('pelanggans.store');
    Route::post('/mekaniks', [PelangganMekanikController::class, 'storeMekanik'])->name('mekaniks.store');
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
});

Route::prefix('pembina')->name('pembina.')->middleware(['auth', "role:pembina,admin"])->group(function () {
    Route::get('/dashboard', [PembinaDashboardController::class, 'index'])->name('dashboard');
    Route::get('/spareparts', [MasterDataController::class, 'spareparts'])->name('spareparts.index');
    Route::get('/spareparts/{id}/detail', [MasterDataController::class, 'showSparepart'])->name('spareparts.show');
    Route::get('/spareparts/{id}/edit', [MasterDataController::class, 'editSparepart'])->name('spareparts.edit');
    Route::post('/spareparts', [MasterDataController::class, 'storeSparepart'])->name('spareparts.store');
    Route::put('/spareparts/{id}', [MasterDataController::class, 'updateSparepart'])->name('spareparts.update');
    Route::delete('/spareparts/{id}', [MasterDataController::class, 'destroySparepart'])->name('spareparts.destroy');
    Route::get('/jasa-supplier', [MasterDataController::class, 'jasaSupplier'])->name('jasa_supplier.index');
    Route::post('/jasa-servis', [MasterDataController::class, 'storeJasa'])->name('jasa.store');
    Route::delete('/jasa-servis/{id}', [MasterDataController::class, 'destroyJasa'])->name('jasa.destroy');
    Route::post('/suppliers', [MasterDataController::class, 'storeSupplier'])->name('suppliers.store');
    Route::delete('/suppliers/{id}', [MasterDataController::class, 'destroySupplier'])->name('suppliers.destroy');
    Route::get('/audit-stok', [AuditOperasionalController::class, 'auditStok'])->name('audit.index');
    Route::post('/stock-opname', [AuditOperasionalController::class, 'storeOpname'])->name('opname.store');
    Route::get('/pengeluaran', [AuditOperasionalController::class, 'pengeluaran'])->name('pengeluaran.index');
    Route::post('/pengeluaran', [AuditOperasionalController::class, 'storePengeluaran'])->name('pengeluaran.store');
    Route::delete('/pengeluaran/{id}', [AuditOperasionalController::class, 'destroyPengeluaran'])->name('pengeluaran.destroy');
    Route::get('/laporan', [AuditOperasionalController::class, 'laporan'])->name('laporan.index');
    Route::get('/laporan/export-csv', [AuditOperasionalController::class, 'exportCsv'])->name('laporan.csv');
    Route::get('/akun', [AuditOperasionalController::class, 'akun'])->name('akun.index');
    Route::post('/akun', [AuditOperasionalController::class, 'storeAkun'])->name('akun.store');
    Route::patch('/akun/{id}/toggle', [AuditOperasionalController::class, 'toggleAkun'])->name('akun.toggle');
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
});

Route::middleware(['auth'])->group(function () {
});


Route::middleware(['auth'])->group(function () {
});


Route::middleware(['auth'])->withoutMiddleware(['role', 'isAdmin', 'isPembina', 'admin', 'pembina'])->group(function () {
});


// Clean profil routes
Route::middleware(['web', 'auth'])->group(function () {
});






Route::get('/admin/profil', [\App\Http\Controllers\ProfilController::class, 'edit'])->name('admin.profil.edit');
Route::any('/admin/profil', [\App\Http\Controllers\ProfilController::class, 'update'])->name('admin.profil.update');
Route::any('/pembina/profil', [\App\Http\Controllers\ProfilController::class, 'update'])->name('pembina.profil.update');

Route::match(['put','patch'], '/pembina/jasa-supplier/jasa/{id}', [\App\Http\Controllers\Pembina\MasterDataController::class, 'updateJasa'])->middleware('auth');
Route::match(['put','patch'], '/pembina/jasa-supplier/supplier/{id}', [\App\Http\Controllers\Pembina\MasterDataController::class, 'updateSupplier'])->middleware('auth');

// HG_FIX_SUPPLIER_DELETE
Route::delete('/pembina/jasa-supplier/supplier/{id}', [\App\Http\Controllers\Pembina\MasterDataController::class, 'destroySupplier'])->middleware('auth');
Route::delete('/pembina/jasa-supplier/jasa/{id}', [\App\Http\Controllers\Pembina\MasterDataController::class, 'destroyJasa'])->middleware('auth');

Route::middleware(['auth'])->group(function () {
    Route::get('/pembina/profil', [\App\Http\Controllers\ProfilController::class, 'edit'])->name('pembina.profil.edit');
    Route::put('/pembina/profil', [\App\Http\Controllers\ProfilController::class, 'update'])->name('pembina.profil.update');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/pembina/kategori-pemasukan', [\App\Http\Controllers\Pembina\AuditOperasionalController::class, 'kategoriPemasukan'])->name('pembina.kategori-pemasukan.index');
    Route::post('/pembina/kategori-pemasukan', [\App\Http\Controllers\Pembina\AuditOperasionalController::class, 'storeKategoriPemasukan'])->name('pembina.kategori-pemasukan.store');
    Route::delete('/pembina/kategori-pemasukan/{id}', [\App\Http\Controllers\Pembina\AuditOperasionalController::class, 'destroyKategoriPemasukan'])->name('pembina.kategori-pemasukan.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/pembina/pemasukan', [\App\Http\Controllers\Pembina\AuditOperasionalController::class, 'pemasukan'])->name('pembina.pemasukan.index');
    Route::post('/pembina/pemasukan', [\App\Http\Controllers\Pembina\AuditOperasionalController::class, 'storePemasukan'])->name('pembina.pemasukan.store');
    Route::delete('/pembina/pemasukan/{id}', [\App\Http\Controllers\Pembina\AuditOperasionalController::class, 'destroyPemasukan'])->name('pembina.pemasukan.destroy');
});

/* HG_ADMIN_EQUAL_PEMBINA_ROUTES */
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::post('/audit-stok', [\App\Http\Controllers\Pembina\MasterDataController::class, 'storeOpname']);
    Route::get('/spareparts', [\App\Http\Controllers\Pembina\MasterDataController::class, 'spareparts'])->name('admin.spareparts.index');
    Route::get('/spareparts/{id}/detail', [\App\Http\Controllers\Pembina\MasterDataController::class, 'showSparepart'])->name('admin.spareparts.show');
    Route::get('/spareparts/{id}/edit', [\App\Http\Controllers\Pembina\MasterDataController::class, 'editSparepart'])->name('admin.spareparts.edit');
    Route::post('/spareparts', [\App\Http\Controllers\Pembina\MasterDataController::class, 'storeSparepart'])->name('admin.spareparts.store');
    Route::put('/spareparts/{id}', [\App\Http\Controllers\Pembina\MasterDataController::class, 'updateSparepart'])->name('admin.spareparts.update');
    Route::delete('/spareparts/{id}', [\App\Http\Controllers\Pembina\MasterDataController::class, 'destroySparepart'])->name('admin.spareparts.destroy');
    Route::get('/jasa-supplier', [\App\Http\Controllers\Pembina\MasterDataController::class, 'jasaSupplier'])->name('admin.jasa_supplier.index');
    Route::post('/jasa-servis', [\App\Http\Controllers\Pembina\MasterDataController::class, 'storeJasa'])->name('admin.jasa.store');
    Route::delete('/jasa-servis/{id}', [\App\Http\Controllers\Pembina\MasterDataController::class, 'destroyJasa'])->name('admin.jasa.destroy');
    Route::post('/suppliers', [\App\Http\Controllers\Pembina\MasterDataController::class, 'storeSupplier'])->name('admin.suppliers.store');
    Route::delete('/suppliers/{id}', [\App\Http\Controllers\Pembina\MasterDataController::class, 'destroySupplier'])->name('admin.suppliers.destroy');
    Route::get('/audit-stok', [\App\Http\Controllers\Pembina\AuditOperasionalController::class, 'auditStok'])->name('admin.audit.index');
    Route::post('/stock-opname', [\App\Http\Controllers\Pembina\AuditOperasionalController::class, 'storeOpname'])->name('admin.opname.store');
    Route::get('/pengeluaran', [\App\Http\Controllers\Pembina\AuditOperasionalController::class, 'pengeluaran'])->name('admin.pengeluaran.index');
    Route::post('/pengeluaran', [\App\Http\Controllers\Pembina\AuditOperasionalController::class, 'storePengeluaran'])->name('admin.pengeluaran.store');
    Route::delete('/pengeluaran/{id}', [\App\Http\Controllers\Pembina\AuditOperasionalController::class, 'destroyPengeluaran'])->name('admin.pengeluaran.destroy');
    Route::get('/laporan', [\App\Http\Controllers\Pembina\AuditOperasionalController::class, 'laporan'])->name('admin.laporan.index');
    Route::get('/laporan/export-csv', [\App\Http\Controllers\Pembina\AuditOperasionalController::class, 'exportCsv'])->name('admin.laporan.csv');
    Route::get('/profil', [\App\Http\Controllers\ProfilController::class, 'edit']);
    Route::put('/profil', [\App\Http\Controllers\ProfilController::class, 'update']);
    Route::post('/profil', [\App\Http\Controllers\ProfilController::class, 'update']);
    Route::patch('/profil', [\App\Http\Controllers\ProfilController::class, 'update']);
    Route::delete('/profil', [\App\Http\Controllers\ProfilController::class, 'update']);
    Route::options('/profil', [\App\Http\Controllers\ProfilController::class, 'update']);
    Route::query('/profil', [\App\Http\Controllers\ProfilController::class, 'update']);
    Route::put('/jasa-supplier/jasa/{id}', [\App\Http\Controllers\Pembina\MasterDataController::class, 'updateJasa']);
    Route::patch('/jasa-supplier/jasa/{id}', [\App\Http\Controllers\Pembina\MasterDataController::class, 'updateJasa']);
    Route::put('/jasa-supplier/supplier/{id}', [\App\Http\Controllers\Pembina\MasterDataController::class, 'updateSupplier']);
    Route::patch('/jasa-supplier/supplier/{id}', [\App\Http\Controllers\Pembina\MasterDataController::class, 'updateSupplier']);
    Route::delete('/jasa-supplier/supplier/{id}', [\App\Http\Controllers\Pembina\MasterDataController::class, 'destroySupplier']);
    Route::delete('/jasa-supplier/jasa/{id}', [\App\Http\Controllers\Pembina\MasterDataController::class, 'destroyJasa']);
    Route::get('/kategori-pemasukan', [\App\Http\Controllers\Pembina\AuditOperasionalController::class, 'kategoriPemasukan'])->name('admin.kategori-pemasukan.index');
    Route::post('/kategori-pemasukan', [\App\Http\Controllers\Pembina\AuditOperasionalController::class, 'storeKategoriPemasukan'])->name('admin.kategori-pemasukan.store');
    Route::delete('/kategori-pemasukan/{id}', [\App\Http\Controllers\Pembina\AuditOperasionalController::class, 'destroyKategoriPemasukan'])->name('admin.kategori-pemasukan.destroy');
    Route::get('/pemasukan', [\App\Http\Controllers\Pembina\AuditOperasionalController::class, 'pemasukan'])->name('admin.pemasukan.index');
    Route::post('/pemasukan', [\App\Http\Controllers\Pembina\AuditOperasionalController::class, 'storePemasukan'])->name('admin.pemasukan.store');
    Route::delete('/pemasukan/{id}', [\App\Http\Controllers\Pembina\AuditOperasionalController::class, 'destroyPemasukan'])->name('admin.pemasukan.destroy');
});

Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/wo', fn() => redirect('/admin/work-orders'));
});

// HG_TARIF_JASA_AUDIT_ROUTES
\Illuminate\Support\Facades\Route::middleware(['web', 'auth'])->group(function () {
    $resolveJasaTable = function () {
        foreach (['tarif_jasas', 'jasa_servis', 'jasas', 'services'] as $tbl) {
            if (\Illuminate\Support\Facades\Schema::hasTable($tbl)) return $tbl;
        }
        return null;
    };

    $saveTarifJasa = function (\Illuminate\Http\Request $request, $id = null) use ($resolveJasaTable) {
        $tbl = $resolveJasaTable();
        if (!$tbl) {
            return back()->with('error', 'Tabel tarif jasa tidak ditemukan.');
        }
        $cols = \Illuminate\Support\Facades\Schema::getColumnListing($tbl);
        $user = auth()->user();
        $actorName = $user->name ?? 'Admin Hunter Garage';
        $actorRole = strtolower($user->role ?? 'admin');

        $kode = trim($request->input('kode') ?? $request->input('kode_jasa') ?? ('JS-' . rand(100, 999)));
        $nama = trim($request->input('nama') ?? $request->input('nama_jasa') ?? '');
        $tarifBaru = (int) preg_replace('/[^0-9]/', '', (string) ($request->input('tarif') ?? $request->input('harga') ?? 0));

        if ($nama === '') {
            return back()->with('error', 'Nama jasa servis wajib diisi.');
        }

        $data = [];
        foreach (['kode', 'kode_jasa'] as $kc) {
            if (in_array($kc, $cols, true)) $data[$kc] = $kode;
        }
        foreach (['nama', 'nama_jasa'] as $nc) {
            if (in_array($nc, $cols, true)) $data[$nc] = $nama;
        }
        foreach (['tarif', 'harga'] as $tc) {
            if (in_array($tc, $cols, true)) $data[$tc] = $tarifBaru;
        }

        $redirectUrl = str_starts_with($request->path(), 'admin') ? '/admin/jasa-supplier' : '/pembina/jasa-supplier';

        if ($id) {
            $old = \Illuminate\Support\Facades\DB::table($tbl)->where('id', $id)->first();
            $oldKode = $old->kode ?? $old->kode_jasa ?? $kode;
            $oldNama = $old->nama ?? $old->nama_jasa ?? $nama;
            $oldTarif = (int) ($old->tarif ?? $old->harga ?? 0);

            if (in_array('updated_at', $cols, true)) $data['updated_at'] = now();
            \Illuminate\Support\Facades\DB::table($tbl)->where('id', $id)->update($data);

            $changes = [];
            if ($oldNama !== $nama) {
                $changes[] = "Nama Jasa: \"{$oldNama}\" → \"{$nama}\"";
            }
            if ($oldTarif !== $tarifBaru) {
                $changes[] = "Tarif: Rp " . number_format($oldTarif, 0, ',', '.') . " → Rp " . number_format($tarifBaru, 0, ',', '.');
            }
            if (empty($changes)) {
                $changes[] = "Pembaruan data jasa (Tarif tetap Rp " . number_format($tarifBaru, 0, ',', '.') . ")";
            }

            \Illuminate\Support\Facades\DB::table('audit_tarif_jasas')->insert([
                'user_id'          => $user->id ?? null,
                'actor_name'       => $actorName,
                'actor_role'       => $actorRole,
                'aksi'             => 'UBAH_HARGA',
                'kode_jasa'        => $oldKode,
                'nama_jasa'        => $nama,
                'tarif_lama'       => $oldTarif,
                'tarif_baru'       => $tarifBaru,
                'detail_perubahan' => implode(' • ', $changes),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            return redirect($redirectUrl)->with('success', 'Tarif jasa "' . $nama . '" diperbarui & perubahan tercatat di Audit Laporan Pembina.');
        } else {
            if (isset($data['kode_jasa']) && \Illuminate\Support\Facades\DB::table('jasa_servis')->where('kode_jasa', $data['kode_jasa'])->exists()) {
                return back()->withInput()->with('error', 'Kode jasa "' . $data['kode_jasa'] . '" sudah digunakan! Gunakan kode lain (misal JS-004) atau edit jasa yang sudah ada.');
            }
            if (in_array('created_at', $cols, true)) $data['created_at'] = now();
            if (in_array('updated_at', $cols, true)) $data['updated_at'] = now();
            \Illuminate\Support\Facades\DB::table($tbl)->insert($data);

            \Illuminate\Support\Facades\DB::table('audit_tarif_jasas')->insert([
                'user_id'          => $user->id ?? null,
                'actor_name'       => $actorName,
                'actor_role'       => $actorRole,
                'aksi'             => 'TAMBAH',
                'kode_jasa'        => $kode,
                'nama_jasa'        => $nama,
                'tarif_lama'       => null,
                'tarif_baru'       => $tarifBaru,
                'detail_perubahan' => 'Menambahkan layanan jasa baru dengan tarif Rp ' . number_format($tarifBaru, 0, ',', '.'),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            return redirect($redirectUrl)->with('success', 'Tarif jasa baru "' . $nama . '" disimpan & otomatis tercatat di Laporan Pembina.');
        }
    };

    \Illuminate\Support\Facades\Route::post('/admin/jasa-supplier/tarif-jasa', fn(\Illuminate\Http\Request $r) => $saveTarifJasa($r, null));
    \Illuminate\Support\Facades\Route::post('/admin/jasa-supplier/tarif-jasa/{id}', fn(\Illuminate\Http\Request $r, $id) => $saveTarifJasa($r, $id));
    \Illuminate\Support\Facades\Route::post('/pembina/jasa-supplier/tarif-jasa', fn(\Illuminate\Http\Request $r) => $saveTarifJasa($r, null));
    \Illuminate\Support\Facades\Route::post('/pembina/jasa-supplier/tarif-jasa/{id}', fn(\Illuminate\Http\Request $r, $id) => $saveTarifJasa($r, $id));

    // Hapus tarif jasa HANYA diizinkan untuk Pembina
    \Illuminate\Support\Facades\Route::post('/pembina/jasa-supplier/tarif-jasa/{id}/delete', function ($id) use ($resolveJasaTable) {
        if (strtolower(auth()->user()->role ?? '') !== 'pembina') {
            return back()->with('error', 'Akses ditolak: Admin tidak diperbolehkan menghapus tarif jasa.');
        }
        $tbl = $resolveJasaTable();
        if ($tbl) {
            $old = \Illuminate\Support\Facades\DB::table($tbl)->where('id', $id)->first();
            \Illuminate\Support\Facades\DB::table($tbl)->where('id', $id)->delete();
            if ($old) {
                \Illuminate\Support\Facades\DB::table('audit_tarif_jasas')->insert([
                    'user_id'          => auth()->id(),
                    'actor_name'       => auth()->user()->name ?? 'Pembina',
                    'actor_role'       => 'pembina',
                    'aksi'             => 'HAPUS',
                    'kode_jasa'        => $old->kode ?? $old->kode_jasa ?? '-',
                    'nama_jasa'        => $old->nama ?? $old->nama_jasa ?? 'Jasa',
                    'tarif_lama'       => (int) ($old->tarif ?? $old->harga ?? 0),
                    'tarif_baru'       => 0,
                    'detail_perubahan' => 'Menghapus layanan jasa (Tarif sebelumnya Rp ' . number_format((int) ($old->tarif ?? $old->harga ?? 0), 0, ',', '.') . ')',
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ]);
            }
        }
        return redirect('/pembina/jasa-supplier')->with('success', 'Tarif jasa berhasil dihapus.');
    });
});
// END_HG_TARIF_JASA_AUDIT_ROUTES

// HG_PEMBINA_LAPORAN_CRUD_ROUTES
\Illuminate\Support\Facades\Route::middleware(['web', 'auth'])->prefix('pembina/laporan-crud')->group(function () {
    $onlyPembina = function () {
        if (strtolower(auth()->user()->role ?? '') !== 'pembina') {
            abort(403, 'Hanya Pembina yang dapat mengubah atau menghapus data laporan.');
        }
    };

    // A. Edit & Hapus Transaksi Operasional
    \Illuminate\Support\Facades\Route::post('/transaksi/{id}/update', function (\Illuminate\Http\Request $request, $id) use ($onlyPembina) {
        $onlyPembina();
        foreach (['transaksis', 'transactions', 'penjualans'] as $tbl) {
            if (\Illuminate\Support\Facades\Schema::hasTable($tbl)) {
                $cols = \Illuminate\Support\Facades\Schema::getColumnListing($tbl);
                $data = [];
                if ($request->filled('metode_pembayaran')) {
                    foreach (['metode_pembayaran', 'metode'] as $mc) {
                        if (in_array($mc, $cols, true)) $data[$mc] = $request->input('metode_pembayaran');
                    }
                }
                if ($request->has('total_nominal')) {
                    $nom = (int) preg_replace('/[^0-9]/', '', (string) $request->input('total_nominal'));
                    foreach (['total_harga', 'total_bayar', 'total'] as $tc) {
                        if (in_array($tc, $cols, true)) $data[$tc] = $nom;
                    }
                }
                if ($request->has('catatan')) {
                    foreach (['catatan', 'keterangan', 'rincian'] as $cc) {
                        if (in_array($cc, $cols, true)) $data[$cc] = $request->input('catatan');
                    }
                }
                if (in_array('updated_at', $cols, true)) $data['updated_at'] = now();
                \Illuminate\Support\Facades\DB::table($tbl)->where('id', $id)->update($data);
                break;
            }
        }
        return redirect('/pembina/laporan')->with('success', 'Log transaksi operasional berhasil diperbarui oleh Pembina.');
    });

    \Illuminate\Support\Facades\Route::post('/transaksi/{id}/delete', function ($id) use ($onlyPembina) {
        $onlyPembina();
        foreach (['transaksi_details', 'detail_transaksis', 'transaksi_items', 'penjualan_details', 'kasir_items'] as $dtbl) {
            if (\Illuminate\Support\Facades\Schema::hasTable($dtbl)) {
                foreach (['transaksi_id', 'penjualan_id', 'transaction_id'] as $fk) {
                    if (\Illuminate\Support\Facades\Schema::hasColumn($dtbl, $fk)) {
                        \Illuminate\Support\Facades\DB::table($dtbl)->where($fk, $id)->delete();
                    }
                }
            }
        }
        foreach (['transaksis', 'transactions', 'penjualans'] as $tbl) {
            if (\Illuminate\Support\Facades\Schema::hasTable($tbl)) {
                \Illuminate\Support\Facades\DB::table($tbl)->where('id', $id)->delete();
                break;
            }
        }
        return redirect('/pembina/laporan')->with('success', 'Log transaksi operasional berhasil dihapus.');
    });

    // B. Edit & Hapus Work Order
    \Illuminate\Support\Facades\Route::post('/work-order/{id}/update', function (\Illuminate\Http\Request $request, $id) use ($onlyPembina) {
        $onlyPembina();
        if (\Illuminate\Support\Facades\Schema::hasTable('work_orders')) {
            $cols = \Illuminate\Support\Facades\Schema::getColumnListing('work_orders');
            $data = [];
            if ($request->filled('plat_nomor')) {
                foreach (['plat_nomor', 'no_polisi'] as $pc) {
                    if (in_array($pc, $cols, true)) $data[$pc] = $request->input('plat_nomor');
                }
            }
            if ($request->filled('jenis_kendaraan')) {
                foreach (['jenis_kendaraan', 'kendaraan'] as $kc) {
                    if (in_array($kc, $cols, true)) $data[$kc] = $request->input('jenis_kendaraan');
                }
            }
            if ($request->has('keluhan') && in_array('keluhan', $cols, true)) {
                $data['keluhan'] = $request->input('keluhan');
            }
            if ($request->filled('status') && in_array('status', $cols, true)) {
                $data['status'] = $request->input('status');
            }
            if (in_array('updated_at', $cols, true)) $data['updated_at'] = now();
            \Illuminate\Support\Facades\DB::table('work_orders')->where('id', $id)->update($data);
        }
        return redirect('/pembina/laporan')->with('success', 'Data Work Order berhasil diperbarui oleh Pembina.');
    });

    \Illuminate\Support\Facades\Route::post('/work-order/{id}/delete', function ($id) use ($onlyPembina) {
        $onlyPembina();
        if (\Illuminate\Support\Facades\Schema::hasTable('work_orders')) {
            \Illuminate\Support\Facades\DB::table('work_orders')->where('id', $id)->delete();
        }
        return redirect('/pembina/laporan')->with('success', 'Data Work Order berhasil dihapus.');
    });

    // C. Edit & Hapus Audit Tarif Jasa
    \Illuminate\Support\Facades\Route::post('/audit-jasa/{id}/update', function (\Illuminate\Http\Request $request, $id) use ($onlyPembina) {
        $onlyPembina();
        if (\Illuminate\Support\Facades\Schema::hasTable('audit_tarif_jasas')) {
            \Illuminate\Support\Facades\DB::table('audit_tarif_jasas')->where('id', $id)->update([
                'kode_jasa'        => $request->input('kode_jasa', '-'),
                'nama_jasa'        => $request->input('nama_jasa', '-'),
                'detail_perubahan' => $request->input('detail_perubahan', '-'),
                'updated_at'       => now(),
            ]);
        }
        return redirect('/pembina/laporan')->with('success', 'Catatan audit tarif jasa berhasil diperbarui.');
    });

    \Illuminate\Support\Facades\Route::post('/audit-jasa/{id}/delete', function ($id) use ($onlyPembina) {
        $onlyPembina();
        if (\Illuminate\Support\Facades\Schema::hasTable('audit_tarif_jasas')) {
            \Illuminate\Support\Facades\DB::table('audit_tarif_jasas')->where('id', $id)->delete();
        }
        return redirect('/pembina/laporan')->with('success', 'Catatan audit tarif jasa berhasil dihapus.');
    });
});
// END_HG_PEMBINA_LAPORAN_CRUD_ROUTES

// HG_SPAREPARTS_AUDIT_CRUD_ROUTES
\Illuminate\Support\Facades\Route::middleware(['web', 'auth'])->group(function () {
    $saveSparepartWithAudit = function (\Illuminate\Http\Request $request, $id = null) {
        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('spareparts')) {
                return back()->with('error', 'Tabel spareparts tidak ditemukan.');
            }
            $cols = \Illuminate\Support\Facades\Schema::getColumnListing('spareparts');
            $user = auth()->user();
            $actorName = $user->name ?? 'Admin Hunter Garage';
            $actorRole = strtolower($user->role ?? 'admin');

            $pickVal = function (array $keys, $default = null) use ($request) {
                foreach ($keys as $k) {
                    if ($request->has($k) && $request->input($k) !== null && $request->input($k) !== '') {
                        return $request->input($k);
                    }
                }
                return $default;
            };

            $kode = $pickVal(['kode', 'kode_sparepart', 'sku'], 'SP-' . rand(100, 999));
            $nama = $pickVal(['nama', 'nama_sparepart'], 'Sparepart');
            $merk = $pickVal(['merk', 'merek'], '-');
            $tipe = $pickVal(['tipe_kendaraan', 'kendaraan', 'jenis_kendaraan'], 'All Unit');
            $hpp  = (int) $pickVal(['hpp', 'harga_beli', 'harga_modal'], 0);
            $jual = (int) $pickVal(['harga_jual', 'harga'], 0);
            $stok = (int) $pickVal(['stok', 'jumlah_stok'], 0);
            $min  = (int) $pickVal(['stok_minimal', 'min_stok', 'minimum_stok'], 5);
            $rak  = $pickVal(['rak', 'lokasi_rak'], '-');

            $map = [
                'kode' => $kode, 'kode_sparepart' => $kode, 'sku' => $kode,
                'nama' => $nama, 'nama_sparepart' => $nama,
                'merk' => $merk, 'merek' => $merk,
                'tipe_kendaraan' => $tipe, 'kendaraan' => $tipe,
                'hpp' => $hpp, 'harga_beli' => $hpp, 'harga_modal' => $hpp,
                'harga_jual' => $jual, 'harga' => $jual,
                'stok' => $stok, 'jumlah_stok' => $stok,
                'stok_minimal' => $min, 'min_stok' => $min,
                'rak' => $rak, 'lokasi_rak' => $rak,
            ];

            $data = [];
            foreach ($map as $col => $val) {
                if (in_array($col, $cols, true)) {
                    $data[$col] = $val;
                }
            }

            $fotoChanged = false;
            if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
                $file = $request->file('foto');
                $fname = 'sp_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
                $destDir = public_path('images/sparepart');
                if (!is_dir($destDir)) @mkdir($destDir, 0775, true);
                $file->move($destDir, $fname);
                $relPath = 'images/sparepart/' . $fname;

                foreach (['foto', 'gambar', 'image', 'photo'] as $imgCol) {
                    if (in_array($imgCol, $cols, true)) {
                        $data[$imgCol] = $relPath;
                    }
                }
                $fotoChanged = true;
            }

            $redirectBack = str_starts_with($request->path(), 'admin') ? '/admin/spareparts' : '/pembina/spareparts';

            if ($id) {
                $old = \Illuminate\Support\Facades\DB::table('spareparts')->where('id', $id)->first();
                if (in_array('updated_at', $cols, true)) $data['updated_at'] = now();
                \Illuminate\Support\Facades\DB::table('spareparts')->where('id', $id)->update($data);

                $diffs = [];
                if ($old) {
                    $oldKode = $old->kode ?? $old->kode_sparepart ?? $old->sku ?? $kode;
                    $oldNama = $old->nama ?? $old->nama_sparepart ?? $nama;
                    $oldHpp  = (int) ($old->hpp ?? $old->harga_beli ?? $old->harga_modal ?? 0);
                    $oldJual = (int) ($old->harga_jual ?? $old->harga ?? 0);
                    $oldStok = (int) ($old->stok ?? $old->jumlah_stok ?? 0);
                    $oldRak  = $old->rak ?? $old->lokasi_rak ?? '-';

                    if ($oldKode !== $kode) $diffs[] = "SKU: {$oldKode} → {$kode}";
                    if ($oldNama !== $nama) $diffs[] = "Nama: \"{$oldNama}\" → \"{$nama}\"";
                    if ($oldHpp !== $hpp)   $diffs[] = "HPP: Rp " . number_format($oldHpp, 0, ',', '.') . " → Rp " . number_format($hpp, 0, ',', '.');
                    if ($oldJual !== $jual) $diffs[] = "Harga Jual: Rp " . number_format($oldJual, 0, ',', '.') . " → Rp " . number_format($jual, 0, ',', '.');
                    if ($oldStok !== $stok) $diffs[] = "Stok: {$oldStok} → {$stok}";
                    if ($oldRak !== $rak)   $diffs[] = "Rak: {$oldRak} → {$rak}";
                    if ($fotoChanged)       $diffs[] = "Memperbarui foto produk";
                }
                if (empty($diffs)) {
                    $diffs[] = "Memperbarui data sparepart (Harga Jual Rp " . number_format($jual, 0, ',', '.') . ", Stok {$stok})";
                }

                \Illuminate\Support\Facades\DB::table('audit_spareparts')->insert([
                    'user_id'          => $user->id ?? null,
                    'actor_name'       => $actorName,
                    'actor_role'       => $actorRole,
                    'aksi'             => 'EDIT',
                    'kode_sku'         => $kode,
                    'nama_sparepart'   => $nama,
                    'detail_perubahan' => implode(' • ', $diffs),
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ]);

                return redirect($redirectBack)->with('success', 'Perubahan sparepart "' . $nama . '" disimpan & tercatat di Laporan Pembina!');
            } else {
                if (in_array('created_at', $cols, true)) $data['created_at'] = now();
                if (in_array('updated_at', $cols, true)) $data['updated_at'] = now();
                \Illuminate\Support\Facades\DB::table('spareparts')->insert($data);

                \Illuminate\Support\Facades\DB::table('audit_spareparts')->insert([
                    'user_id'          => $user->id ?? null,
                    'actor_name'       => $actorName,
                    'actor_role'       => $actorRole,
                    'aksi'             => 'TAMBAH',
                    'kode_sku'         => $kode,
                    'nama_sparepart'   => $nama,
                    'detail_perubahan' => 'Input sparepart baru • HPP: Rp ' . number_format($hpp, 0, ',', '.') . ' • Harga Jual: Rp ' . number_format($jual, 0, ',', '.') . ' • Stok Awal: ' . $stok,
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ]);

                return redirect($redirectBack)->with('success', 'Sparepart baru "' . $nama . '" ditambahkan & tercatat di Laporan Pembina!');
            }
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal memproses sparepart: ' . $e->getMessage());
        }
    };

            $deleteSparepartWithAudit = function (\Illuminate\Http\Request $request, $id) {
        $redirectBack = str_starts_with($request->path(), 'admin') ? '/admin/spareparts' : '/pembina/spareparts';
        if (!\Illuminate\Support\Facades\Schema::hasTable('spareparts')) {
            return redirect($redirectBack)->with('error', 'Tabel spareparts tidak ditemukan.');
        }

        $old = \Illuminate\Support\Facades\DB::table('spareparts')->where('id', $id)->first();
        if (!$old) {
            return redirect($redirectBack)->with('error', 'Data sparepart tidak ditemukan.');
        }

        $user = auth()->user();
        $kode = $old->kode ?? $old->kode_sparepart ?? $old->sku ?? '-';
        $nama = $old->nama ?? $old->nama_sparepart ?? 'Sparepart';
        $jual = (int) ($old->harga_jual ?? $old->harga ?? 0);
        $stok = (int) ($old->stok ?? $old->jumlah_stok ?? 0);

        // Simpan snapshot lengkap sebelum dihapus agar Pembina bisa mengembalikan kapan saja tanpa input ulang
        $snapshot = (array) $old;

        // Soft-delete agar bisa di-restore utuh oleh Pembina (dan tetap hilang total dari tampilan Admin)
        $cols = \Illuminate\Support\Facades\Schema::getColumnListing('spareparts');
        $upd = [];
        if (in_array('deleted_at', $cols, true)) $upd['deleted_at'] = now();
        if (in_array('is_active', $cols, true)) $upd['is_active'] = 0;
        if (in_array('updated_at', $cols, true)) $upd['updated_at'] = now();
        \Illuminate\Support\Facades\DB::table('spareparts')->where('id', $id)->update($upd);

        if (\Illuminate\Support\Facades\Schema::hasTable('audit_spareparts')) {
            \Illuminate\Support\Facades\DB::table('audit_spareparts')->insert([
                'sparepart_id'     => $old->id,
                'user_id'          => $user->id ?? null,
                'actor_name'       => $user->name ?? 'Admin Hunter Garage',
                'actor_role'       => strtolower($user->role ?? 'admin'),
                'aksi'             => 'HAPUS',
                'kode_sku'         => $kode,
                'nama_sparepart'   => $nama,
                'detail_perubahan' => 'Menghapus sparepart dari katalog (Harga terakhir Rp ' . number_format($jual, 0, ',', '.') . ', Sisa stok: ' . $stok . ')',
                'snapshot_json'    => json_encode($snapshot),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);
        }

        return redirect($redirectBack)->with('success', 'Sparepart "' . $nama . '" berhasil dihapus & masuk riwayat arsip Pembina.');
    };

    \Illuminate\Support\Facades\Route::post('/admin/spareparts', fn(\Illuminate\Http\Request $r) => $saveSparepartWithAudit($r, null));
    \Illuminate\Support\Facades\Route::match(['PUT', 'PATCH', 'POST'], '/admin/spareparts/{id}', fn(\Illuminate\Http\Request $r, $id) => $saveSparepartWithAudit($r, $id));
    \Illuminate\Support\Facades\Route::delete('/admin/spareparts/{id}', fn(\Illuminate\Http\Request $r, $id) => $deleteSparepartWithAudit($r, $id));
    \Illuminate\Support\Facades\Route::post('/admin/spareparts/{id}/delete', fn(\Illuminate\Http\Request $r, $id) => $deleteSparepartWithAudit($r, $id));

    
    // Endpoint RESTORE (Kembalikan Barang Terhapus) khusus Pembina
    \Illuminate\Support\Facades\Route::post('/pembina/laporan-crud/audit-sparepart/{id}/restore', function ($id) {
        if (strtolower(auth()->user()->role ?? '') !== 'pembina') {
            abort(403, 'Hanya Pembina yang dapat memulihkan barang terhapus.');
        }

        $audit = \Illuminate\Support\Facades\DB::table('audit_spareparts')->where('id', $id)->first();
        if (!$audit) {
            return redirect('/pembina/laporan')->with('error', 'Data riwayat audit tidak ditemukan.');
        }

        $spCols = \Illuminate\Support\Facades\Schema::getColumnListing('spareparts');
        $restored = false;

        // 1. Cek jika barisnya masih ada di tabel spareparts (soft-deleted) -> langsung pulihkan deleted_at = null & stok aslinya
        $targetSp = null;
        if (!empty($audit->sparepart_id)) {
            $targetSp = \Illuminate\Support\Facades\DB::table('spareparts')->where('id', $audit->sparepart_id)->first();
        }
        if (!$targetSp && !empty($audit->nama_sparepart)) {
            $targetSp = \Illuminate\Support\Facades\DB::table('spareparts')
                ->whereNotNull('deleted_at')
                ->where(function ($q) use ($audit, $spCols) {
                    if (in_array('nama', $spCols)) $q->orWhere('nama', $audit->nama_sparepart);
                    if (in_array('nama_sparepart', $spCols)) $q->orWhere('nama_sparepart', $audit->nama_sparepart);
                })
                ->first();
        }

        $snap = !empty($audit->snapshot_json) ? json_decode($audit->snapshot_json, true) : [];

        if ($targetSp) {
            $upd = [];
            if (in_array('deleted_at', $spCols, true)) $upd['deleted_at'] = null;
            if (in_array('is_active', $spCols, true)) $upd['is_active'] = 1;
            if (!empty($snap)) {
                if (isset($snap['stok']) && in_array('stok', $spCols, true)) $upd['stok'] = (int) $snap['stok'];
                if (isset($snap['jumlah_stok']) && in_array('jumlah_stok', $spCols, true)) $upd['jumlah_stok'] = (int) $snap['jumlah_stok'];
            }
            if (in_array('updated_at', $spCols, true)) $upd['updated_at'] = now();

            \Illuminate\Support\Facades\DB::table('spareparts')->where('id', $targetSp->id)->update($upd);
            $restored = true;
        } elseif (!empty($snap)) {
            // 2. Jika sudah terhapus fisik, insert ulang otomatis dari snapshot_json tanpa input manual
            unset($snap['id']);
            if (in_array('deleted_at', $spCols, true)) $snap['deleted_at'] = null;
            if (in_array('is_active', $spCols, true)) $snap['is_active'] = 1;
            if (in_array('created_at', $spCols, true)) $snap['created_at'] = now();
            if (in_array('updated_at', $spCols, true)) $snap['updated_at'] = now();
            $cleanInsert = array_intersect_key($snap, array_flip($spCols));
            \Illuminate\Support\Facades\DB::table('spareparts')->insert($cleanInsert);
            $restored = true;
        }

        if ($restored) {
            $user = auth()->user();
            \Illuminate\Support\Facades\DB::table('audit_spareparts')->where('id', $id)->update([
                'restored_at' => now(),
                'updated_at'  => now(),
            ]);

            \Illuminate\Support\Facades\DB::table('audit_spareparts')->insert([
                'sparepart_id'     => $targetSp->id ?? $audit->sparepart_id,
                'user_id'          => $user->id ?? null,
                'actor_name'       => $user->name ?? 'Pembina Hunter Garage',
                'actor_role'       => 'pembina',
                'aksi'             => 'PULIHKAN',
                'kode_sku'         => $audit->kode_sku,
                'nama_sparepart'   => $audit->nama_sparepart,
                'detail_perubahan' => 'Pembina memulihkan kembali sparepart terhapus ke katalog aktif tanpa input ulang',
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            return redirect('/pembina/laporan')->with('success', 'Sparepart "' . $audit->nama_sparepart . '" berhasil dikembalikan ke Master Sparepart & POS Kasir!');
        }

        return redirect('/pembina/laporan')->with('error', 'Data barang tidak dapat dipulihkan.');
    });

    // Endpoint edit/hapus log audit sparepart khusus Pembina di halaman Laporan
    \Illuminate\Support\Facades\Route::post('/pembina/laporan-crud/audit-sparepart/{id}/update', function (\Illuminate\Http\Request $request, $id) {
        if (strtolower(auth()->user()->role ?? '') !== 'pembina') abort(403);
        \Illuminate\Support\Facades\DB::table('audit_spareparts')->where('id', $id)->update([
            'kode_sku'         => $request->input('kode_sku', '-'),
            'nama_sparepart'   => $request->input('nama_sparepart', '-'),
            'detail_perubahan' => $request->input('detail_perubahan', '-'),
            'updated_at'       => now(),
        ]);
        return redirect('/pembina/laporan')->with('success', 'Catatan audit sparepart berhasil diperbarui.');
    });

    \Illuminate\Support\Facades\Route::post('/pembina/laporan-crud/audit-sparepart/{id}/delete', function ($id) {
        if (strtolower(auth()->user()->role ?? '') !== 'pembina') abort(403);
        \Illuminate\Support\Facades\DB::table('audit_spareparts')->where('id', $id)->delete();
        return redirect('/pembina/laporan')->with('success', 'Catatan audit sparepart berhasil dihapus.');
    });
});
// END_HG_SPAREPARTS_AUDIT_CRUD_ROUTES

// HG_SPAREPARTS_DEDICATED_AUDIT_ENDPOINT
\Illuminate\Support\Facades\Route::middleware(['web', 'auth'])->group(function () {
    $handleSpSave = function (\Illuminate\Http\Request $request, $id = null) {
        try {
            $cols = \Illuminate\Support\Facades\Schema::getColumnListing('spareparts');
            $user = auth()->user();
            $actorName = $user->name ?? 'Admin Hunter Garage';
            $actorRole = strtolower($user->role ?? 'admin');

            $pickVal = function (array $keys, $default = null) use ($request) {
                foreach ($keys as $k) {
                    if ($request->has($k) && $request->input($k) !== null && $request->input($k) !== '') {
                        return $request->input($k);
                    }
                }
                return $default;
            };

            $kode = $pickVal(['kode', 'kode_sparepart', 'sku'], 'SP-' . rand(100, 999));
            $nama = $pickVal(['nama', 'nama_sparepart'], 'Sparepart');
            $merk = $pickVal(['merk', 'merek'], '-');
            $tipe = $pickVal(['tipe_kendaraan', 'kendaraan', 'jenis_kendaraan'], 'All Unit');
            $hpp  = (int) preg_replace('/[^0-9]/', '', (string) $pickVal(['hpp', 'harga_beli', 'harga_modal'], 0));
            $jual = (int) preg_replace('/[^0-9]/', '', (string) $pickVal(['harga_jual', 'harga'], 0));
            $stok = (int) preg_replace('/[^0-9]/', '', (string) $pickVal(['stok', 'jumlah_stok'], 0));
            $min  = (int) preg_replace('/[^0-9]/', '', (string) $pickVal(['stok_minimal', 'min_stok', 'minimum_stok'], 5));
            $rak  = $pickVal(['rak', 'lokasi_rak'], '-');

            $map = [
                'kode' => $kode, 'kode_sparepart' => $kode, 'sku' => $kode,
                'nama' => $nama, 'nama_sparepart' => $nama,
                'merk' => $merk, 'merek' => $merk,
                'tipe_kendaraan' => $tipe, 'kendaraan' => $tipe,
                'hpp' => $hpp, 'harga_beli' => $hpp, 'harga_modal' => $hpp,
                'harga_jual' => $jual, 'harga' => $jual,
                'stok' => $stok, 'jumlah_stok' => $stok,
                'stok_minimal' => $min, 'min_stok' => $min,
                'rak' => $rak, 'lokasi_rak' => $rak,
            ];

            $data = [];
            foreach ($map as $col => $val) {
                if (in_array($col, $cols, true)) {
                    $data[$col] = $val;
                }
            }

            $fotoChanged = false;
            if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
                $file = $request->file('foto');
                $fname = 'sp_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
                $destDir = public_path('images/sparepart');
                if (!is_dir($destDir)) @mkdir($destDir, 0775, true);
                $file->move($destDir, $fname);
                $relPath = 'images/sparepart/' . $fname;
                foreach (['foto', 'gambar', 'image', 'photo'] as $imgCol) {
                    if (in_array($imgCol, $cols, true)) $data[$imgCol] = $relPath;
                }
                $fotoChanged = true;
            }

            $redirectBack = str_starts_with($request->path(), 'admin') ? '/admin/spareparts' : '/pembina/spareparts';

            if ($id) {
                $old = \Illuminate\Support\Facades\DB::table('spareparts')->where('id', $id)->first();
                if (in_array('updated_at', $cols, true)) $data['updated_at'] = now();
                \Illuminate\Support\Facades\DB::table('spareparts')->where('id', $id)->update($data);

                $diffs = [];
                if ($old) {
                    $oldKode = $old->kode ?? $old->kode_sparepart ?? $old->sku ?? $kode;
                    $oldNama = $old->nama ?? $old->nama_sparepart ?? $nama;
                    $oldHpp  = (int) ($old->hpp ?? $old->harga_beli ?? $old->harga_modal ?? 0);
                    $oldJual = (int) ($old->harga_jual ?? $old->harga ?? 0);
                    $oldStok = (int) ($old->stok ?? $old->jumlah_stok ?? 0);
                    $oldRak  = $old->rak ?? $old->lokasi_rak ?? '-';

                    if ($oldKode !== $kode) $diffs[] = "SKU: {$oldKode} → {$kode}";
                    if ($oldNama !== $nama) $diffs[] = "Nama: \"{$oldNama}\" → \"{$nama}\"";
                    if ($oldHpp !== $hpp)   $diffs[] = "HPP: Rp " . number_format($oldHpp, 0, ',', '.') . " → Rp " . number_format($hpp, 0, ',', '.');
                    if ($oldJual !== $jual) $diffs[] = "Harga Jual: Rp " . number_format($oldJual, 0, ',', '.') . " → Rp " . number_format($jual, 0, ',', '.');
                    if ($oldStok !== $stok) $diffs[] = "Stok: {$oldStok} → {$stok}";
                    if ($oldRak !== $rak)   $diffs[] = "Rak: {$oldRak} → {$rak}";
                    if ($fotoChanged)       $diffs[] = "Memperbarui foto sparepart";
                }
                if (empty($diffs)) {
                    $diffs[] = "Memperbarui data sparepart (Harga Jual Rp " . number_format($jual, 0, ',', '.') . ", Stok {$stok})";
                }

                \Illuminate\Support\Facades\DB::table('audit_spareparts')->insert([
                    'user_id'          => $user->id ?? null,
                    'actor_name'       => $actorName,
                    'actor_role'       => $actorRole,
                    'aksi'             => 'EDIT',
                    'kode_sku'         => $kode,
                    'nama_sparepart'   => $nama,
                    'detail_perubahan' => implode(' • ', $diffs),
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ]);

                return redirect($redirectBack)->with('success', 'Perubahan sparepart "' . $nama . '" disimpan & masuk ke Laporan Pembina!');
            } else {
                if (in_array('created_at', $cols, true)) $data['created_at'] = now();
                if (in_array('updated_at', $cols, true)) $data['updated_at'] = now();
                \Illuminate\Support\Facades\DB::table('spareparts')->insert($data);

                \Illuminate\Support\Facades\DB::table('audit_spareparts')->insert([
                    'user_id'          => $user->id ?? null,
                    'actor_name'       => $actorName,
                    'actor_role'       => $actorRole,
                    'aksi'             => 'TAMBAH',
                    'kode_sku'         => $kode,
                    'nama_sparepart'   => $nama,
                    'detail_perubahan' => 'Input sparepart baru • HPP: Rp ' . number_format($hpp, 0, ',', '.') . ' • Harga Jual: Rp ' . number_format($jual, 0, ',', '.') . ' • Stok Awal: ' . $stok,
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ]);

                return redirect($redirectBack)->with('success', 'Sparepart baru "' . $nama . '" ditambahkan & masuk ke Laporan Pembina!');
            }
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal menyimpan sparepart: ' . $e->getMessage());
        }
    };

            $handleSpDelete = function (\Illuminate\Http\Request $request, $id) {
        $redirectBack = str_starts_with($request->path(), 'admin') ? '/admin/spareparts' : '/pembina/spareparts';
        if (!\Illuminate\Support\Facades\Schema::hasTable('spareparts')) {
            return redirect($redirectBack)->with('error', 'Tabel spareparts tidak ditemukan.');
        }

        $old = \Illuminate\Support\Facades\DB::table('spareparts')->where('id', $id)->first();
        if (!$old) {
            return redirect($redirectBack)->with('error', 'Data sparepart tidak ditemukan.');
        }

        $user = auth()->user();
        $kode = $old->kode ?? $old->kode_sparepart ?? $old->sku ?? '-';
        $nama = $old->nama ?? $old->nama_sparepart ?? 'Sparepart';
        $jual = (int) ($old->harga_jual ?? $old->harga ?? 0);
        $stok = (int) ($old->stok ?? $old->jumlah_stok ?? 0);

        // Simpan snapshot lengkap sebelum dihapus agar Pembina bisa mengembalikan kapan saja tanpa input ulang
        $snapshot = (array) $old;

        // Soft-delete agar bisa di-restore utuh oleh Pembina (dan tetap hilang total dari tampilan Admin)
        $cols = \Illuminate\Support\Facades\Schema::getColumnListing('spareparts');
        $upd = [];
        if (in_array('deleted_at', $cols, true)) $upd['deleted_at'] = now();
        if (in_array('is_active', $cols, true)) $upd['is_active'] = 0;
        if (in_array('updated_at', $cols, true)) $upd['updated_at'] = now();
        \Illuminate\Support\Facades\DB::table('spareparts')->where('id', $id)->update($upd);

        if (\Illuminate\Support\Facades\Schema::hasTable('audit_spareparts')) {
            \Illuminate\Support\Facades\DB::table('audit_spareparts')->insert([
                'sparepart_id'     => $old->id,
                'user_id'          => $user->id ?? null,
                'actor_name'       => $user->name ?? 'Admin Hunter Garage',
                'actor_role'       => strtolower($user->role ?? 'admin'),
                'aksi'             => 'HAPUS',
                'kode_sku'         => $kode,
                'nama_sparepart'   => $nama,
                'detail_perubahan' => 'Menghapus sparepart dari katalog (Harga terakhir Rp ' . number_format($jual, 0, ',', '.') . ', Sisa stok: ' . $stok . ')',
                'snapshot_json'    => json_encode($snapshot),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);
        }

        return redirect($redirectBack)->with('success', 'Sparepart "' . $nama . '" berhasil dihapus & masuk riwayat arsip Pembina.');
    };

    \Illuminate\Support\Facades\Route::post('/admin/spareparts-audit-save', fn(\Illuminate\Http\Request $r) => $handleSpSave($r, null));
    \Illuminate\Support\Facades\Route::post('/admin/spareparts-audit-save/{id}', fn(\Illuminate\Http\Request $r, $id) => $handleSpSave($r, $id));
    \Illuminate\Support\Facades\Route::post('/admin/spareparts-audit-save/{id}/delete', fn(\Illuminate\Http\Request $r, $id) => $handleSpDelete($r, $id));
    \Illuminate\Support\Facades\Route::post('/pembina/spareparts-audit-save', fn(\Illuminate\Http\Request $r) => $handleSpSave($r, null));
    \Illuminate\Support\Facades\Route::post('/pembina/spareparts-audit-save/{id}', fn(\Illuminate\Http\Request $r, $id) => $handleSpSave($r, $id));
    \Illuminate\Support\Facades\Route::post('/pembina/spareparts-audit-save/{id}/delete', fn(\Illuminate\Http\Request $r, $id) => $handleSpDelete($r, $id));
});
// END_HG_SPAREPARTS_DEDICATED_AUDIT_ENDPOINT

// HG_ADMIN_SEND_LAPORAN_ROUTES
\Illuminate\Support\Facades\Route::middleware(['web', 'auth'])->group(function () {
    \Illuminate\Support\Facades\Route::post('/admin/laporan/kirim', function (\Illuminate\Http\Request $request) {
        foreach (['harga_jual', 'harga_modal', 'stok', 'stok_minimum'] as $numField) {
            if (request()->has($numField) && request($numField) !== null) {
                request()->merge([$numField => preg_replace('/[^0-9]/', '', (string) request($numField))]);
            }
        }
        $request->validate([
            'kategori'    => 'required|string|max:80',
            'judul'       => 'required|string|max:200',
            'isi_laporan' => 'required|string',
        ]);

        \Illuminate\Support\Facades\DB::table('laporan_admins')->insert([
            'user_id'     => auth()->id(),
            'admin_name'  => auth()->user()->name ?? 'Admin Hunter Garage',
            'kategori'    => $request->input('kategori'),
            'judul'       => $request->input('judul'),
            'isi_laporan' => $request->input('isi_laporan'),
            'status_baca' => 'TERKIRIM',
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        return redirect('/admin/laporan')->with('success', 'Laporan berhasil dikirim ke Pembina Hunter Garage!');
    });

    \Illuminate\Support\Facades\Route::post('/pembina/laporan-crud/laporan-admin/{id}/delete', function ($id) {
        if (strtolower(auth()->user()->role ?? '') !== 'pembina') abort(403);
        \Illuminate\Support\Facades\DB::table('laporan_admins')->where('id', $id)->delete();
        return redirect('/pembina/laporan')->with('success', 'Laporan dari Admin berhasil dihapus.');
    });
});
// END_HG_ADMIN_SEND_LAPORAN_ROUTES

// HG_SPAREPARTS_BULK_IMPORT_ROUTES
\Illuminate\Support\Facades\Route::middleware(['web', 'auth'])->group(function () {
    // Download template CSV siap buka di Excel
    \Illuminate\Support\Facades\Route::get('/spareparts-template-csv', function () {
        $csv = "KODE_SKU;NAMA_SPAREPART;MERK;TIPE_KENDARAAN;HPP;HARGA_JUAL;STOK;STOK_MINIMAL;RAK\n"
             . "SP-OLI-002;Oli Gardan Matic 120ml;AHM;Beat / Vario / Scoopy;14000;20000;25;5;RAK-A01\n"
             . "SP-BUSI-001;Busi NGK CPR8EA-9;NGK;NMAX / Vario 150 / CB150R;18000;28000;30;6;RAK-B03\n"
             . "SP-VBL-001;V-Belt Kit + Roller;Gates;Vario 125 / 150;115000;155000;10;3;RAK-C02\n";
        return response($csv, 200, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="template_import_sparepart_hunter_garage.csv"',
        ]);
    });

    $processBulkImport = function (\Illuminate\Http\Request $request) {
        if (!\Illuminate\Support\Facades\Schema::hasTable('spareparts')) {
            return back()->with('error', 'Tabel spareparts tidak ditemukan.');
        }

        $cols = \Illuminate\Support\Facades\Schema::getColumnListing('spareparts');
        $rawText = trim((string) $request->input('paste_data', ''));

        // Jika upload file CSV / XLSX
        if ($request->hasFile('import_file') && $request->file('import_file')->isValid()) {
            $file = $request->file('import_file');
            $ext = strtolower($file->getClientOriginalExtension());
            $path = $file->getRealPath();

            if ($ext === 'xlsx' && class_exists(\ZipArchive::class)) {
                $zip = new \ZipArchive();
                if ($zip->open($path) === true) {
                    $sharedStrings = [];
                    if (($ssXml = $zip->getFromName('xl/sharedStrings.xml')) !== false) {
                        $sx = @simplexml_load_string($ssXml);
                        if ($sx) {
                            foreach ($sx->si as $si) {
                                $txt = '';
                                if (isset($si->t)) $txt .= (string) $si->t;
                                if (isset($si->r)) {
                                    foreach ($si->r as $r) $txt .= (string) $r->t;
                                }
                                $sharedStrings[] = $txt;
                            }
                        }
                    }
                    if (($sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml')) !== false) {
                        $sh = @simplexml_load_string($sheetXml);
                        if ($sh && isset($sh->sheetData->row)) {
                            $lines = [];
                            foreach ($sh->sheetData->row as $row) {
                                $cells = [];
                                foreach ($row->c as $c) {
                                    $t = (string) ($c['t'] ?? '');
                                    $v = (string) ($c->v ?? '');
                                    if ($t === 's' && isset($sharedStrings[(int) $v])) {
                                        $v = $sharedStrings[(int) $v];
                                    }
                                    $cells[] = str_replace(["\t", "\r", "\n"], ' ', $v);
                                }
                                $lines[] = implode("\t", $cells);
                            }
                            $rawText = implode("\n", $lines);
                        }
                    }
                    $zip->close();
                }
            } else {
                $rawText = (string) file_get_contents($path);
            }
        }

        if ($rawText === '') {
            return back()->with('error', 'Data kosong. Silakan paste data dari Excel atau pilih file CSV/XLSX terlebih dahulu.');
        }

        // Ambil info kolom NOT NULL dari SQLite agar tidak pernah kena NOT NULL constraint failed
        $notNullDefaults = [];
        try {
            $pragma = \Illuminate\Support\Facades\DB::select("PRAGMA table_info(spareparts)");
            foreach ($pragma as $colInfo) {
                $cName = $colInfo->name ?? '';
                if ($cName === 'id') continue;
                if ((int) ($colInfo->notnull ?? 0) === 1 && ($colInfo->dflt_value ?? null) === null) {
                    $cType = strtoupper((string) ($colInfo->type ?? ''));
                    $notNullDefaults[$cName] = (str_contains($cType, 'INT') || str_contains($cType, 'DEC') || str_contains($cType, 'FLOAT')) ? 0 : '-';
                }
            }
        } catch (\Throwable $e) {
            // Abaikan jika bukan SQLite
        }

        $lines = preg_split('/\r\n|\r|\n/', $rawText);
        $inserted = 0;
        $updated = 0;

        $parseMoney = function ($val) {
            $clean = preg_replace('/[^0-9]/', '', (string) $val);
            return $clean === '' ? 0 : (int) $clean;
        };

        foreach ($lines as $idx => $line) {
            $line = trim($line);
            if ($line === '') continue;

            if (str_contains($line, "\t")) {
                $parts = explode("\t", $line);
            } elseif (substr_count($line, ';') >= 2) {
                $parts = str_getcsv($line, ';');
            } else {
                $parts = str_getcsv($line, ',');
            }

            $parts = array_map('trim', $parts);

            // Lewati baris header
            if ($idx === 0 && isset($parts[1]) && preg_match('/^(nama|nama_sparepart|produk|barang|item)/i', $parts[1])) {
                continue;
            }
            if ($idx === 0 && isset($parts[0]) && preg_match('/^(kode|kode_sku|sku|no)$/i', $parts[0]) && isset($parts[1]) && preg_match('/nama/i', $parts[1])) {
                continue;
            }

            if (count($parts) >= 5) {
                $kode = $parts[0] !== '' ? $parts[0] : ('SP-' . strtoupper(substr(md5(uniqid((string) $idx, true)), 0, 6)));
                $nama = $parts[1] ?? '';
                $merk = ($parts[2] ?? '') !== '' ? $parts[2] : '-';
                $tipe = ($parts[3] ?? '') !== '' ? $parts[3] : 'All Unit';
                $hpp  = $parseMoney($parts[4] ?? 0);
                $jual = $parseMoney($parts[5] ?? 0);
                $stok = $parseMoney($parts[6] ?? 0);
                $min  = isset($parts[7]) && $parts[7] !== '' ? $parseMoney($parts[7]) : 5;
                $rak  = ($parts[8] ?? '') !== '' ? $parts[8] : '-';
            } elseif (count($parts) >= 2) {
                $kode = 'SP-' . strtoupper(substr(md5(($parts[0] ?? '') . $idx), 0, 6));
                $nama = $parts[0] ?? '';
                $merk = '-';
                $tipe = 'All Unit';
                $jual = $parseMoney($parts[1] ?? 0);
                $hpp  = $parseMoney($parts[2] ?? 0);
                $stok = $parseMoney($parts[3] ?? 0);
                $min  = 5;
                $rak  = '-';
            } else {
                continue;
            }

            if ($nama === '') continue;

            // Sertakan kode_sku sebagai kunci utama kode sparepart di SQLite
            $map = [
                'kode_sku'       => $kode,
                'kode'           => $kode,
                'kode_sparepart' => $kode,
                'sku'            => $kode,
                'nama_sparepart' => $nama,
                'nama'           => $nama,
                'merk'           => $merk,
                'merek'          => $merk,
                'tipe_kendaraan' => $tipe,
                'kendaraan'      => $tipe,
                'harga_modal'    => $hpp,
                'hpp'            => $hpp,
                'harga_beli'     => $hpp,
                'harga_jual'     => $jual,
                'harga'          => $jual,
                'stok'           => $stok,
                'jumlah_stok'    => $stok,
                'stok_minimal'   => $min,
                'stok_min'       => $min,
                'min_stok'       => $min,
                'lokasi_rak'     => $rak,
                'rak'            => $rak,
                'satuan'         => 'Pcs',
            ];

            $payload = $notNullDefaults;
            foreach ($map as $col => $val) {
                if (in_array($col, $cols, true)) {
                    $payload[$col] = $val;
                }
            }
            if (in_array('deleted_at', $cols, true)) $payload['deleted_at'] = null;
            if (in_array('is_active', $cols, true)) $payload['is_active'] = 1;

            // Cek duplikat berdasarkan kode_sku / kode / sku
            $existing = null;
            foreach (['kode_sku', 'kode', 'kode_sparepart', 'sku'] as $kc) {
                if (in_array($kc, $cols, true)) {
                    $existing = \Illuminate\Support\Facades\DB::table('spareparts')->where($kc, $kode)->first();
                    if ($existing) break;
                }
            }

            if ($existing) {
                if (in_array('updated_at', $cols, true)) $payload['updated_at'] = now();
                \Illuminate\Support\Facades\DB::table('spareparts')->where('id', $existing->id)->update($payload);
                $updated++;
            } else {
                if (in_array('created_at', $cols, true)) $payload['created_at'] = now();
                if (in_array('updated_at', $cols, true)) $payload['updated_at'] = now();
                \Illuminate\Support\Facades\DB::table('spareparts')->insert($payload);
                $inserted++;
            }
        }

        $total = $inserted + $updated;
        if ($total === 0) {
            return back()->with('error', 'Tidak ada baris valid yang terbaca. Pastikan minimal berisi Kode/Nama dan Harga.');
        }

        if (\Illuminate\Support\Facades\Schema::hasTable('audit_spareparts')) {
            $user = auth()->user();
            \Illuminate\Support\Facades\DB::table('audit_spareparts')->insert([
                'user_id'          => $user->id ?? null,
                'actor_name'       => $user->name ?? 'Admin Hunter Garage',
                'actor_role'       => strtolower($user->role ?? 'admin'),
                'aksi'             => 'TAMBAH',
                'kode_sku'         => 'IMPORT-MASSAL',
                'nama_sparepart'   => "{$total} Item Sparepart",
                'detail_perubahan' => "Import massal via Excel/Paste: {$inserted} barang baru ditambahkan, {$updated} barang diperbarui",
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);
        }

        $redirectBack = str_starts_with($request->path(), 'admin') ? '/admin/spareparts' : '/pembina/spareparts';
        return redirect($redirectBack)->with('success', "Berhasil mengimport {$total} produk ({$inserted} baru, {$updated} diperbarui)! Silakan klik Edit pada kartu untuk menambahkan foto.");
    };

    \Illuminate\Support\Facades\Route::post('/admin/spareparts-bulk-import', $processBulkImport);
    \Illuminate\Support\Facades\Route::post('/pembina/spareparts-bulk-import', $processBulkImport);
});
// END_HG_SPAREPARTS_BULK_IMPORT_ROUTES

// HG_SPAREPARTS_BULK_DELETE_ROUTES
\Illuminate\Support\Facades\Route::middleware(['web', 'auth'])->group(function () {
    $processBulkDelete = function (\Illuminate\Http\Request $request) {
        if (!\Illuminate\Support\Facades\Schema::hasTable('spareparts')) {
            return back()->with('error', 'Tabel spareparts tidak ditemukan.');
        }

        $idsToDelete = $request->input('delete_ids', []);
        if (!is_array($idsToDelete) || empty($idsToDelete)) {
            return back()->with('error', 'Tidak ada barang yang dipilih untuk dihapus.');
        }

        $idsToDelete = array_map('intval', $idsToDelete);
        $cols = \Illuminate\Support\Facades\Schema::getColumnListing('spareparts');
        $targets = \Illuminate\Support\Facades\DB::table('spareparts')->whereIn('id', $idsToDelete)->get();

        if ($targets->isEmpty()) {
            return back()->with('error', 'Data sparepart yang dipilih tidak ditemukan.');
        }

        $user = auth()->user();
        $deletedCount = 0;

        foreach ($targets as $item) {
            $kode = $item->kode_sku ?? $item->kode ?? $item->kode_sparepart ?? $item->sku ?? '-';
            $nama = $item->nama_sparepart ?? $item->nama ?? 'Sparepart';
            $jual = (int) ($item->harga_jual ?? $item->harga ?? 0);
            $stok = (int) ($item->stok ?? $item->jumlah_stok ?? 0);
            $snapshot = (array) $item;

            // Soft-delete agar tetap aman dari Foreign Key & bisa dipulihkan Pembina jika diperlukan
            $upd = [];
            if (in_array('deleted_at', $cols, true)) $upd['deleted_at'] = now();
            if (in_array('is_active', $cols, true)) $upd['is_active'] = 0;
            if (in_array('updated_at', $cols, true)) $upd['updated_at'] = now();

            if (!empty($upd)) {
                \Illuminate\Support\Facades\DB::table('spareparts')->where('id', $item->id)->update($upd);
            } else {
                \Illuminate\Support\Facades\DB::table('spareparts')->where('id', $item->id)->delete();
            }

            if (\Illuminate\Support\Facades\Schema::hasTable('audit_spareparts')) {
                \Illuminate\Support\Facades\DB::table('audit_spareparts')->insert([
                    'sparepart_id'     => $item->id,
                    'user_id'          => $user->id ?? null,
                    'actor_name'       => $user->name ?? 'Admin Hunter Garage',
                    'actor_role'       => strtolower($user->role ?? 'admin'),
                    'aksi'             => 'HAPUS',
                    'kode_sku'         => $kode,
                    'nama_sparepart'   => $nama,
                    'detail_perubahan' => 'Hapus massal dari katalog (Harga terakhir Rp ' . number_format($jual, 0, ',', '.') . ', Sisa stok: ' . $stok . ')',
                    'snapshot_json'    => json_encode($snapshot),
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ]);
            }

            $deletedCount++;
        }

        $redirectBack = str_starts_with($request->path(), 'admin') ? '/admin/spareparts' : '/pembina/spareparts';
        return redirect($redirectBack)->with('success', "Berhasil menghapus {$deletedCount} produk terpilih (barang yang dikecualikan tetap aman di katalog).");
    };

    \Illuminate\Support\Facades\Route::post('/admin/spareparts-bulk-delete', $processBulkDelete);
    \Illuminate\Support\Facades\Route::post('/pembina/spareparts-bulk-delete', $processBulkDelete);
});
// END_HG_SPAREPARTS_BULK_DELETE_ROUTES

// HG_ADMIN_PROFIL_SYNC_ROUTES
\Illuminate\Support\Facades\Route::middleware(['web', 'auth'])->group(function () {
    $saveMyProfile = function (\Illuminate\Http\Request $request) {
        $user = auth()->user();
        if (!$user) {
            return redirect('/login');
        }

        foreach (['harga_jual', 'harga_modal', 'stok', 'stok_minimum'] as $numField) {
            if (request()->has($numField) && request($numField) !== null) {
                request()->merge([$numField => preg_replace('/[^0-9]/', '', (string) request($numField))]);
            }
        }
        $request->validate([
            'name'     => 'required|string|max:150',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'no_wa'    => 'nullable|string|max:40',
            'alamat'   => 'nullable|string|max:500',
            'password' => 'nullable|string|min:6',
            'foto'     => 'nullable|image|max:2048',
        ]);

        $cols = \Illuminate\Support\Facades\Schema::getColumnListing('users');
                $formatWa62 = function ($raw) {
            $digits = preg_replace('/[^0-9]/', '', (string) $raw);
            if ($digits === '') return '';
            if (str_starts_with($digits, '62')) {
                $digits = substr($digits, 2);
            } elseif (str_starts_with($digits, '0')) {
                $digits = substr($digits, 1);
            }
            return $digits !== '' ? ('+62' . $digits) : '';
        };
        $data = [
            'name'  => trim($request->input('name')),
            'email' => trim($request->input('email')),
        ];

        if (in_array('no_wa', $cols, true)) {
            $data['no_wa'] = $formatWa62($request->input('no_wa', ''));
        }
        if (in_array('alamat', $cols, true)) {
            $data['alamat'] = trim((string) $request->input('alamat', ''));
        }

        if ($request->filled('password')) {
            $newPass = $request->input('password');
            $data['password'] = \Illuminate\Support\Facades\Hash::make($newPass);
            if (in_array('password_info', $cols, true)) {
                $data['password_info'] = $newPass;
            }
        }

        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            $file = $request->file('foto');
            $fname = 'avatar_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $destDir = public_path('images/profil');
            if (!is_dir($destDir)) @mkdir($destDir, 0775, true);
            $file->move($destDir, $fname);
            $relPath = 'images/profil/' . $fname;

            foreach (['foto', 'avatar', 'photo', 'profile_photo_path'] as $fCol) {
                if (in_array($fCol, $cols, true)) {
                    $data[$fCol] = $relPath;
                }
            }
        }

        if (in_array('updated_at', $cols, true)) {
            $data['updated_at'] = now();
        }

        \Illuminate\Support\Facades\DB::table('users')->where('id', $user->id)->update($data);

        $redirectBack = str_starts_with($request->path(), 'pembina') ? '/pembina/profil' : '/admin/profil';
        return redirect($redirectBack)->with('success', 'Profil berhasil diperbarui & otomatis tersinkron ke Kelola Akun Pembina!');
    };

    \Illuminate\Support\Facades\Route::post('/admin/profil-update', $saveMyProfile);
    \Illuminate\Support\Facades\Route::post('/pembina/profil-update', $saveMyProfile);
});
// END_HG_ADMIN_PROFIL_SYNC_ROUTES

// HG_PEMBINA_AKUN_DIRECT_ROUTE
\Illuminate\Support\Facades\Route::middleware(['web', 'auth'])->group(function () {
    \Illuminate\Support\Facades\Route::get('/pembina/akun', function () {
        if (strtolower(auth()->user()->role ?? '') !== 'pembina') abort(403);
        return view('pembina.akun_lengkap');
    })->name('pembina.akun.index');
});
// END_HG_PEMBINA_AKUN_DIRECT_ROUTE

// HG_PEMBINA_KELOLA_AKUN_ROUTES
\Illuminate\Support\Facades\Route::middleware(['web', 'auth'])->prefix('pembina/akun-crud')->group(function () {
    $onlyPembina = function () {
        if (strtolower(auth()->user()->role ?? '') !== 'pembina') {
            abort(403, 'Hanya Pembina yang dapat mengelola akun.');
        }
    };

    // Fallback jika user me-refresh URL /pembina/akun-crud/store (method GET)
    \Illuminate\Support\Facades\Route::get('/store', fn() => redirect('/pembina/akun'));

    // Tambah Akun Admin Baru Lengkap (Tanpa Gateway Token Eksternal)
    \Illuminate\Support\Facades\Route::post('/store', function (\Illuminate\Http\Request $request) use ($onlyPembina) {
        $onlyPembina();
        foreach (['harga_jual', 'harga_modal', 'stok', 'stok_minimum'] as $numField) {
            if (request()->has($numField) && request($numField) !== null) {
                request()->merge([$numField => preg_replace('/[^0-9]/', '', (string) request($numField))]);
            }
        }
        $request->validate([
            'name'     => 'required|string|max:150',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'no_wa'    => 'required|string|max:40',
        ]);

        $cols = \Illuminate\Support\Facades\Schema::getColumnListing('users');
        $rawPass = $request->input('password');
        $namaAdmin = trim($request->input('name'));
        $emailAdmin = trim($request->input('email'));
        $alamatAdmin = trim((string) $request->input('alamat', '-'));

        $dWa = preg_replace('/[^0-9]/', '', (string) $request->input('no_wa', ''));
        if (str_starts_with($dWa, '0')) {
            $dWa = '62' . substr($dWa, 1);
        } elseif ($dWa !== '' && !str_starts_with($dWa, '62')) {
            $dWa = '62' . $dWa;
        }
        $waFormatted = $dWa !== '' ? ('+' . $dWa) : '-';

        $data = [
            'name'       => $namaAdmin,
            'email'      => $emailAdmin,
            'password'   => \Illuminate\Support\Facades\Hash::make($rawPass),
            'created_at' => now(),
            'updated_at' => now(),
        ];
        if (in_array('role', $cols, true)) $data['role'] = 'admin';
        if (in_array('no_wa', $cols, true)) $data['no_wa'] = $waFormatted;
        if (in_array('alamat', $cols, true)) $data['alamat'] = $alamatAdmin;
        if (in_array('password_info', $cols, true)) $data['password_info'] = $rawPass;
        if (in_array('is_active', $cols, true)) $data['is_active'] = 1;

        \Illuminate\Support\Facades\DB::table('users')->insert($data);

        $welcomeText = "Halo *{$namaAdmin}*! 👋\n\n"
            . "Selamat bergabung di keluarga besar *Bengkel Hunter Garage & Hunter Shop*! 🔧🏍️\n"
            . "Akun operasional *Admin* Anda telah berhasil dibuat.\n\n"
            . "📋 *Detail Akses Login:*\n"
            . "• *Nama:* {$namaAdmin}\n"
            . "• *Role:* ADMIN\n"
            . "• *Email Login:* {$emailAdmin}\n"
            . "• *Password:* {$rawPass}\n"
            . "• *Link Login:* " . url('/login') . "\n\n"
            . "Semangat bekerja dan berikan pelayanan terbaik untuk pelanggan Hunter Garage! 💪🔥";

        $waUrl = $dWa !== '' ? ('https://wa.me/' . $dWa . '?text=' . rawurlencode($welcomeText)) : '';

        return redirect('/pembina/akun')
            ->with('success', 'Akun Admin "' . $namaAdmin . '" berhasil dibuat!')
            ->with('new_account_card', [
                'name'    => $namaAdmin,
                'email'   => $emailAdmin,
                'pass'    => $rawPass,
                'wa'      => $waFormatted,
                'wa_url'  => $waUrl,
                'message' => $welcomeText,
            ]);
    });

    // Edit Profil, No WA, Alamat & Reset Password Akun
    \Illuminate\Support\Facades\Route::post('/{id}/update', function (\Illuminate\Http\Request $request, $id) use ($onlyPembina) {
        $onlyPembina();
        $user = \Illuminate\Support\Facades\DB::table('users')->where('id', $id)->first();
        if (!$user) {
            return redirect('/pembina/akun')->with('error', 'Akun tidak ditemukan.');
        }

        $cols = \Illuminate\Support\Facades\Schema::getColumnListing('users');
        $data = [];
        if ($request->filled('name')) $data['name'] = trim($request->input('name'));
        if ($request->filled('email')) $data['email'] = trim($request->input('email'));
        if (in_array('no_wa', $cols, true)) {
            $dWa = preg_replace('/[^0-9]/', '', (string) $request->input('no_wa', ''));
            $dWa = str_starts_with($dWa, '62') ? substr($dWa, 2) : (str_starts_with($dWa, '0') ? substr($dWa, 1) : $dWa);
            $data['no_wa'] = $dWa !== '' ? ('+62' . $dWa) : '-';
        }
        if (in_array('alamat', $cols, true)) $data['alamat'] = trim((string) $request->input('alamat', '-'));

        if ($request->filled('password')) {
            $newPass = $request->input('password');
            $data['password'] = \Illuminate\Support\Facades\Hash::make($newPass);
            if (in_array('password_info', $cols, true)) {
                $data['password_info'] = $newPass;
            }
        }
        if (in_array('updated_at', $cols, true)) $data['updated_at'] = now();

        \Illuminate\Support\Facades\DB::table('users')->where('id', $id)->update($data);
        return redirect('/pembina/akun')->with('success', 'Data akun "' . ($data['name'] ?? $user->name) . '" berhasil diperbarui!');
    });

    // Toggle Aktif / Nonaktif
    \Illuminate\Support\Facades\Route::post('/{id}/toggle', function ($id) use ($onlyPembina) {
        $onlyPembina();
        $user = \Illuminate\Support\Facades\DB::table('users')->where('id', $id)->first();
        if ($user && \Illuminate\Support\Facades\Schema::hasColumn('users', 'is_active')) {
            $nextState = !((bool) ($user->is_active ?? 1));
            \Illuminate\Support\Facades\DB::table('users')->where('id', $id)->update([
                'is_active'  => $nextState ? 1 : 0,
                'updated_at' => now(),
            ]);
            return redirect('/pembina/akun')->with('success', 'Status akun "' . $user->name . '" diubah menjadi ' . ($nextState ? 'AKTIF' : 'NONAKTIF') . '.');
        }
        return redirect('/pembina/akun');
    });

    // Hapus Akun Admin
    \Illuminate\Support\Facades\Route::post('/{id}/delete', function ($id) use ($onlyPembina) {
        $onlyPembina();
        if ((int) $id === (int) auth()->id()) {
            return redirect('/pembina/akun')->with('error', 'Tidak dapat menghapus akun Pembina yang sedang login.');
        }
        \Illuminate\Support\Facades\DB::table('users')->where('id', $id)->delete();
        return redirect('/pembina/akun')->with('success', 'Akun berhasil dihapus.');
    });
});
// END_HG_PEMBINA_KELOLA_AKUN_ROUTES
