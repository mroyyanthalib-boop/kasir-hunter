<?php

namespace App\Http\Controllers\Pembina;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MasterDataController extends Controller
{
    public function spareparts()
    {
        $spareparts = DB::table('spareparts')->whereNull('deleted_at')->orderBy('nama_sparepart')->get();
        return view('pembina.master.spareparts', compact('spareparts'));
    }

    public function showSparepart(int $id)
    {
        $sp = DB::table('spareparts')->whereNull('deleted_at')->where('id', $id)->firstOrFail();
        $movements = DB::table('stock_movements')
            ->leftJoin('users', 'stock_movements.user_id', '=', 'users.id')
            ->select('stock_movements.*', 'users.name as petugas')
            ->where('sparepart_id', $id)
            ->orderByDesc('stock_movements.id')
            ->take(15)
            ->get();

        return view('pembina.master.sparepart_detail', compact('sp', 'movements'));
    }

    public function storeSparepart(Request $request)
    {
        if (!request()->filled('harga_modal')) { request()->merge(['harga_modal' => 0]); }
        if (!request()->filled('stok')) { request()->merge(['stok' => 0]); }
        if (!request()->filled('stok_minimum')) { request()->merge(['stok_minimum' => 0]); }
        foreach (['harga_jual', 'harga_modal', 'stok', 'stok_minimum'] as $numField) {
            if (request()->has($numField) && request($numField) !== null) {
                request()->merge([$numField => preg_replace('/[^0-9]/', '', (string) request($numField))]);
            }
        }
        $v = $request->validate([
            'kode_sku'       => ['nullable', 'string', 'max:50'],
            'nama_sparepart' => ['required', 'string', 'max:150'],
            'merk'           => ['nullable', 'string', 'max:100'],
            'tipe_kendaraan' => ['nullable', 'string', 'max:100'],
            'harga_modal'    => ['nullable', 'numeric', 'min:0'],
            'harga_jual'     => ['required', 'numeric', 'min:0'],
            'stok'           => ['nullable', 'integer', 'min:0'],
            'stok_minimum'   => ['nullable', 'integer', 'min:0'],
            'lokasi_rak'     => ['nullable', 'string', 'max:50'],
            'foto'           => ['nullable', 'image', 'max:4096'],
        ]);
        if (empty($v['kode_sku'])) { $v['kode_sku'] = isset($sp) && !empty($sp->kode_sku) ? $sp->kode_sku : ('SP-' . strtoupper(substr(uniqid(), -6))); }
        $v['harga_modal'] = (int) ($v['harga_modal'] ?? 0);
        $v['stok'] = (int) ($v['stok'] ?? 0);
        if (empty($v['kode_sku'])) { $v['kode_sku'] = isset($sp) && !empty($sp->kode_sku) ? $sp->kode_sku : ('SP-' . strtoupper(substr(uniqid(), -6))); }

        $fotoName = null;
        if ($request->hasFile('foto')) {
            $dir = public_path('images/sparepart');
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $file = $request->file('foto');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $fotoName = Str::slug($v['nama_sparepart']) . '-' . time() . '.' . $ext;
            $file->move($dir, $fotoName);
        }

        unset($v['foto']);
        $v['satuan'] = ($v['satuan'] ?? '') ?: 'pcs';
        $v['foto'] = $fotoName;

        DB::table('spareparts')->whereNull('deleted_at')->insert($v + ['created_at' => now(), 'updated_at' => now()]);

        return back()->with('success', 'Master sparepart berhasil ditambahkan.');
    }

    public function editSparepart(int $id)
    {
        $sp = DB::table('spareparts')->whereNull('deleted_at')->where('id', $id)->firstOrFail();
        return view('pembina.master.sparepart_edit', compact('sp'));
    }

    public function updateSparepart(Request $request, int $id)
    {
        $sp = DB::table('spareparts')->whereNull('deleted_at')->where('id', $id)->firstOrFail();
        foreach (['harga_jual', 'harga_modal', 'stok', 'stok_minimum'] as $numField) {
            if (request()->has($numField) && request($numField) !== null) {
                request()->merge([$numField => preg_replace('/[^0-9]/', '', (string) request($numField))]);
            }
        }
        $v = $request->validate([
            'kode_sku'       => ['nullable', 'string', 'max:50'],
            'nama_sparepart' => ['required', 'string', 'max:150'],
            'merk'           => ['nullable', 'string', 'max:100'],
            'tipe_kendaraan' => ['nullable', 'string', 'max:100'],
            'harga_modal'    => ['nullable', 'numeric', 'min:0'],
            'harga_jual'     => ['required', 'numeric', 'min:0'],
            'stok'           => ['nullable', 'integer', 'min:0'],
            'stok_minimum'   => ['nullable', 'integer', 'min:0'],
            'lokasi_rak'     => ['nullable', 'string', 'max:50'],
            'foto'           => ['nullable', 'image', 'max:4096'],
        ]);
        if (empty($v['kode_sku'])) { $v['kode_sku'] = isset($sp) && !empty($sp->kode_sku) ? $sp->kode_sku : ('SP-' . strtoupper(substr(uniqid(), -6))); }
        $v['harga_modal'] = (int) ($v['harga_modal'] ?? 0);
        $v['stok'] = (int) ($v['stok'] ?? 0);
        if (empty($v['kode_sku'])) { $v['kode_sku'] = isset($sp) && !empty($sp->kode_sku) ? $sp->kode_sku : ('SP-' . strtoupper(substr(uniqid(), -6))); }

        $fotoName = $sp->foto;
        if ($request->hasFile('foto')) {
            $dir = public_path('images/sparepart');
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            if (!empty($sp->foto)) {
                $old = $dir . DIRECTORY_SEPARATOR . basename((string) $sp->foto);
                if (is_file($old)) @unlink($old);
            }
            $file = $request->file('foto');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $fotoName = Str::slug($v['nama_sparepart']) . '-' . time() . '.' . $ext;
            $file->move($dir, $fotoName);
        }

        unset($v['foto']);
        $v['satuan'] = ($v['satuan'] ?? '') ?: ($sp->satuan ?: 'pcs');
        $v['foto'] = $fotoName;

        DB::table('spareparts')->whereNull('deleted_at')->where('id', $id)->update($v + ['updated_at' => now()]);

        return redirect(request()->is('admin/*') ? '/admin/spareparts' : '/pembina/spareparts')->with('success', 'Data & harga sparepart berhasil diperbarui.');
    }

    public function destroySparepart(int $id)
    {
        $sp = DB::table('spareparts')->whereNull('deleted_at')->where('id', $id)->first();
        if ($sp && !empty($sp->foto)) {
            $old = public_path('images/sparepart/' . basename((string) $sp->foto));
            if (is_file($old)) @unlink($old);
        }
        DB::table('spareparts')->whereNull('deleted_at')->where('id', $id)->delete();
        return back()->with('success', 'Sparepart dihapus.');
    }

    public function jasaSupplier()
    {
        $jasas = DB::table('jasa_servis')->orderBy('nama_jasa')->get();
        $suppliers = DB::table('suppliers')->orderBy('nama_supplier')->get();
        return view('pembina.master.jasa_supplier', compact('jasas', 'suppliers'));
    }

    public function storeJasa(Request $request)
    {
        foreach (['harga_jual', 'harga_modal', 'stok', 'stok_minimum'] as $numField) {
            if (request()->has($numField) && request($numField) !== null) {
                request()->merge([$numField => preg_replace('/[^0-9]/', '', (string) request($numField))]);
            }
        }
        $v = $request->validate([
            'kode_sku'       => ['nullable', 'string', 'max:50'],
            'nama_sparepart' => ['required', 'string', 'max:150'],
            'merk'           => ['nullable', 'string', 'max:100'],
            'tipe_kendaraan' => ['nullable', 'string', 'max:100'],
            'harga_modal'    => ['nullable', 'numeric', 'min:0'],
            'harga_jual'     => ['required', 'numeric', 'min:0'],
            'stok'           => ['nullable', 'integer', 'min:0'],
            'stok_minimum'   => ['nullable', 'integer', 'min:0'],
            'lokasi_rak'     => ['nullable', 'string', 'max:50'],
            'foto'           => ['nullable', 'image', 'max:4096'],
        ]);
        if (empty($v['kode_sku'])) { $v['kode_sku'] = isset($sp) && !empty($sp->kode_sku) ? $sp->kode_sku : ('SP-' . strtoupper(substr(uniqid(), -6))); }
        $v['harga_modal'] = (int) ($v['harga_modal'] ?? 0);
        $v['stok'] = (int) ($v['stok'] ?? 0);
        if (empty($v['kode_sku'])) { $v['kode_sku'] = isset($sp) && !empty($sp->kode_sku) ? $sp->kode_sku : ('SP-' . strtoupper(substr(uniqid(), -6))); }
        DB::table('jasa_servis')->insert($v + ['estimasi_menit' => 30, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
        return back()->with('success', 'Tarif jasa servis ditambahkan.');
    }

    public function destroyJasa(int $id)
    {
        DB::table('jasa_servis')->where('id', $id)->delete();
        return back()->with('success', 'Tarif jasa dihapus.');
    }

    public function storeSupplier(Request $request)
    {
        foreach (['harga_jual', 'harga_modal', 'stok', 'stok_minimum'] as $numField) {
            if (request()->has($numField) && request($numField) !== null) {
                request()->merge([$numField => preg_replace('/[^0-9]/', '', (string) request($numField))]);
            }
        }
        $v = $request->validate([
            'kode_sku'       => ['nullable', 'string', 'max:50'],
            'nama_sparepart' => ['required', 'string', 'max:150'],
            'merk'           => ['nullable', 'string', 'max:100'],
            'tipe_kendaraan' => ['nullable', 'string', 'max:100'],
            'harga_modal'    => ['nullable', 'numeric', 'min:0'],
            'harga_jual'     => ['required', 'numeric', 'min:0'],
            'stok'           => ['nullable', 'integer', 'min:0'],
            'stok_minimum'   => ['nullable', 'integer', 'min:0'],
            'lokasi_rak'     => ['nullable', 'string', 'max:50'],
            'foto'           => ['nullable', 'image', 'max:4096'],
        ]);
        if (empty($v['kode_sku'])) { $v['kode_sku'] = isset($sp) && !empty($sp->kode_sku) ? $sp->kode_sku : ('SP-' . strtoupper(substr(uniqid(), -6))); }
        $v['harga_modal'] = (int) ($v['harga_modal'] ?? 0);
        $v['stok'] = (int) ($v['stok'] ?? 0);
        if (empty($v['kode_sku'])) { $v['kode_sku'] = isset($sp) && !empty($sp->kode_sku) ? $sp->kode_sku : ('SP-' . strtoupper(substr(uniqid(), -6))); }
        DB::table('suppliers')->insert($v + ['created_at' => now(), 'updated_at' => now()]);
        return back()->with('success', 'Supplier ditambahkan.');
    }

    public function destroySupplier(int $id)
    {
        DB::table('suppliers')->where('id', $id)->delete();
        return back()->with('success', 'Supplier dihapus.');
    }

    public function updateJasa(\Illuminate\Http\Request $request, $id)
    {
        foreach (['harga_jual', 'harga_modal', 'stok', 'stok_minimum'] as $numField) {
            if (request()->has($numField) && request($numField) !== null) {
                request()->merge([$numField => preg_replace('/[^0-9]/', '', (string) request($numField))]);
            }
        }
        $request->validate([
            'kode_jasa' => 'required|string|max:50',
            'nama_jasa' => 'required|string|max:150',
            'tarif' => 'required|numeric|min:0',
        ]);
        \Illuminate\Support\Facades\DB::table('jasa_servis')->where('id', $id)->update([
            'kode_jasa' => $request->kode_jasa,
            'nama_jasa' => $request->nama_jasa,
            'tarif' => $request->tarif,
            'updated_at' => now(),
        ]);
        return back()->with('success', 'Tarif jasa berhasil diperbarui.');
    }

    public function updateSupplier(\Illuminate\Http\Request $request, $id)
    {
        foreach (['harga_jual', 'harga_modal', 'stok', 'stok_minimum'] as $numField) {
            if (request()->has($numField) && request($numField) !== null) {
                request()->merge([$numField => preg_replace('/[^0-9]/', '', (string) request($numField))]);
            }
        }
        $request->validate([
            'nama_supplier' => 'required|string|max:150',
            'kontak' => 'nullable|string|max:100',
            'alamat' => 'nullable|string|max:255',
        ]);
        \Illuminate\Support\Facades\DB::table('suppliers')->where('id', $id)->update([
            'nama_supplier' => $request->nama_supplier,
            'kontak' => $request->kontak,
            'alamat' => $request->alamat,
            'updated_at' => now(),
        ]);
        return back()->with('success', 'Data supplier berhasil diperbarui.');
    }

        public function storeOpname(\Illuminate\Http\Request $request)
    {
        try {
            foreach (['harga_jual', 'harga_modal', 'stok', 'stok_minimum'] as $numField) {
            if (request()->has($numField) && request($numField) !== null) {
                request()->merge([$numField => preg_replace('/[^0-9]/', '', (string) request($numField))]);
            }
        }
        $request->validate([
                'sparepart_id' => 'required',
                'stok' => 'required|numeric|min:0',
                'alasan_selisih' => 'nullable|string|max:255',
            ]);

            $alasanText = trim((string) ($request->alasan_selisih ?? '')) !== ''
                ? trim((string) $request->alasan_selisih)
                : 'Penyesuaian stok fisik';

            $targetTable = null;
            foreach (['spareparts', 'produks', 'barangs'] as $tbl) {
                if (\Illuminate\Support\Facades\Schema::hasTable($tbl)) {
                    $targetTable = $tbl;
                    break;
                }
            }

            if (!$targetTable) {
                return redirect((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'audit-stok')->with('error', 'Tabel sparepart tidak ditemukan.');
            }

            $cols = \Illuminate\Support\Facades\Schema::getColumnListing($targetTable);
            $stokCol = in_array('stok', $cols) ? 'stok' : (in_array('stok_awal', $cols) ? 'stok_awal' : null);
            $item = \Illuminate\Support\Facades\DB::table($targetTable)->where('id', $request->sparepart_id)->first();

            if (!$item) {
                return redirect((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'audit-stok')->with('error', 'Data sparepart tidak ditemukan.');
            }

            $stokLama = $stokCol ? (int) ($item->{$stokCol} ?? 0) : 0;
            $stokBaru = (int) ($request->stok ?? 0);
            $selisih = $stokBaru - $stokLama;

            if ($stokCol) {
                $upd = [$stokCol => $stokBaru];
                if (in_array('updated_at', $cols)) {
                    $upd['updated_at'] = now();
                }
                \Illuminate\Support\Facades\DB::table($targetTable)->where('id', $request->sparepart_id)->update($upd);
            }

            foreach (['stock_opnames', 'kartu_stoks', 'mutasi_stoks', 'audits'] as $mTbl) {
                if (!\Illuminate\Support\Facades\Schema::hasTable($mTbl)) {
                    continue;
                }
                $mCols = \Illuminate\Support\Facades\Schema::getColumnListing($mTbl);
                $row = [];

                $map = [
                    'sparepart_id'   => $request->sparepart_id,
                    'produk_id'      => $request->sparepart_id,
                    'barang_id'      => $request->sparepart_id,
                    'jenis'          => 'OPNAME',
                    'tipe'           => 'OPNAME',
                    'perubahan'      => ($selisih >= 0 ? '+' : '') . $selisih,
                    'selisih'        => $selisih,
                    'stok'     => $stokBaru,
                    'stok_sistem'    => $stokLama,
                    'stok_awal'      => $stokLama,
                    'stok_sebelum'   => $stokLama,
                    'stok_sesudah'   => $stokBaru,
                    'stok_akhir'     => $stokBaru,
                    'alasan'         => $alasanText,
                    'alasan_selisih' => $alasanText,
                    'catatan'        => $alasanText,
                    'keterangan'     => $alasanText,
                    'petugas'        => auth()->user()?->name ?? 'Pembina',
                    'user_id'        => auth()->id() ?? 1,
                    'created_by'     => auth()->id() ?? 1,
                    'tanggal_opname' => now()->toDateString(),
            'stok_sistem' => (int) ($sp->stok ?? $sparepart->stok ?? 0),
            'stok_fisik' => (int) ($request->stok_fisik ?? 0),
                    'tanggal'        => now()->toDateString(),
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ];

                foreach ($map as $col => $val) {
                    if (in_array($col, $mCols)) {
                        $row[$col] = $val;
                    }
                }

                $pragma = \Illuminate\Support\Facades\DB::select("PRAGMA table_info(\"{$mTbl}\")");
                foreach ($pragma as $info) {
                    $colName = $info->name ?? null;
                    $isNotNull = (int) ($info->notnull ?? 0) === 1;
                    $hasDefault = $info->dflt_value !== null;
                    $isPk = (int) ($info->pk ?? 0) === 1;
                    if ($colName && !$isPk && $isNotNull && !$hasDefault && !array_key_exists($colName, $row)) {
                        $type = strtoupper((string) ($info->type ?? 'TEXT'));
                        if (str_contains($type, 'INT') || str_contains($type, 'DEC') || str_contains($type, 'NUM') || str_contains($type, 'REAL')) {
                            $row[$colName] = 0;
                        } else {
                            $row[$colName] = $alasanText;
                        }
                    }
                }

                if (!empty($row)) {
                    \Illuminate\Support\Facades\DB::table($mTbl)->insert($row);
                }
                break;
            }

            return redirect((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'audit-stok')->with('success', 'Stock opname berhasil disimpan.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'audit-stok')->withErrors($e->validator)->withInput();
        } catch (\Throwable $e) {
            return redirect((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'audit-stok')->with('error', 'Gagal menyimpan stock opname: ' . $e->getMessage());
        }
    }
}
