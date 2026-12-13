<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasirPosController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->input('q'));
        $spQuery = DB::table('spareparts')->where('stok', '>', 0)->orderBy('nama_sparepart');
        if ($q !== '') {
            $spQuery->where(function ($sub) use ($q) {
                $sub->where('nama_sparepart', 'like', "%{$q}%")
                    ->orWhere('kode_sku', 'like', "%{$q}%")
                    ->orWhere('tipe_kendaraan', 'like', "%{$q}%");
            });
        }
        $spareparts = $spQuery->get();
        $jasas = DB::table('jasa_servis')->where('is_active', true)->orderBy('nama_jasa')->get();
        $pelanggans = DB::table('pelanggans')->orderBy('nama')->get();
        $workOrders = DB::table('work_orders')->whereIn('status', ['antre', 'dikerjakan', 'selesai'])->orderByDesc('id')->get();
        $transaksisHarian = DB::table('transaksis')
            ->leftJoin('pelanggans', 'transaksis.pelanggan_id', '=', 'pelanggans.id')
            ->leftJoin('work_orders', 'transaksis.work_order_id', '=', 'work_orders.id')
            ->select('transaksis.*', 'pelanggans.nama as nama_pelanggan', 'work_orders.plat_nomor')
            ->whereDate('transaksis.created_at', now()->toDateString())
            ->orderByDesc('transaksis.id')
            ->get();

        return view('admin.kasir.index', compact('spareparts', 'jasas', 'pelanggans', 'workOrders', 'transaksisHarian', 'q'));
    }

    public function store(Request $request)
    {
        foreach (['harga_jual', 'harga_modal', 'stok', 'stok_minimum'] as $numField) {
            if (request()->has($numField) && request($numField) !== null) {
                request()->merge([$numField => preg_replace('/[^0-9]/', '', (string) request($numField))]);
            }
        }
        $request->validate([
            'pelanggan_id'      => ['nullable', 'integer'],
            'work_order_id'     => ['nullable', 'integer'],
            'metode_pembayaran' => ['required', 'in:tunai,qris,transfer'],
            'uang_diterima'     => ['required', 'integer', 'min:0'],
        ]);

        $spItems = array_filter((array) $request->input('spareparts', []), fn($r) => !empty($r['id']) && (int)($r['qty'] ?? 0) > 0);
        $jasaItems = array_filter((array) $request->input('jasas', []), fn($r) => !empty($r['id']) && (int)($r['qty'] ?? 0) > 0);

        if (empty($spItems) && empty($jasaItems)) {
            return back()->withInput()->withErrors(['kasir' => 'Pilih minimal 1 item sparepart atau jasa servis.']);
        }

        try {
            $trxId = DB::transaction(function () use ($request, $spItems, $jasaItems) {
                $totalSp = 0;
                $totalJasa = 0;
                $totalHpp = 0;
                $spRows = [];
                $jasaRows = [];

                foreach ($spItems as $row) {
                    $sp = DB::table('spareparts')->where('id', (int)$row['id'])->lockForUpdate()->first();
                    if (!$sp) continue;
                    $qty = (int) $row['qty'];
                    if ($sp->stok < $qty) {
                        throw new \RuntimeException("Stok {$sp->nama_sparepart} tidak cukup (sisa {$sp->stok}).");
                    }
                    $sub = (int) $sp->harga_jual * $qty;
                    $hpp = (int) $sp->harga_modal * $qty;
                    $totalSp += $sub;
                    $totalHpp += $hpp;
                    $spRows[] = ['sp' => $sp, 'qty' => $qty, 'sub' => $sub];
                }

                foreach ($jasaItems as $row) {
                    $js = DB::table('jasa_servis')->where('id', (int)$row['id'])->first();
                    if (!$js) continue;
                    $qty = (int) $row['qty'];
                    $sub = (int) $js->tarif * $qty;
                    $totalJasa += $sub;
                    $jasaRows[] = ['js' => $js, 'qty' => $qty, 'sub' => $sub];
                }

                $totalBayar = $totalSp + $totalJasa;
                $uangDiterima = (int) $request->input('uang_diterima');
                if ($uangDiterima < $totalBayar) {
                    throw new \RuntimeException('Uang diterima kurang dari total pembayaran.');
                }

                $woId = $request->filled('work_order_id') ? (int) $request->input('work_order_id') : null;
                $pelangganId = $request->filled('pelanggan_id') ? (int) $request->input('pelanggan_id') : null;
                if ($woId && !$pelangganId) {
                    $wo = DB::table('work_orders')->where('id', $woId)->first();
                    $pelangganId = $wo?->pelanggan_id;
                }

                $noInvoice = 'HG-INV-' . now()->format('YmdHis') . '-' . random_int(10, 99);
                $id = DB::table('transaksis')->insertGetId([
                    'no_invoice'        => $noInvoice,
                    'work_order_id'     => $woId,
                    'pelanggan_id'      => $pelangganId,
                    'user_id'           => auth()->id(),
                    'total_sparepart'   => $totalSp,
                    'total_jasa'        => $totalJasa,
                    'total_bayar'       => $totalBayar,
                    'total_hpp'         => $totalHpp,
                    'uang_diterima'     => $uangDiterima,
                    'kembalian'         => $uangDiterima - $totalBayar,
                    'metode_pembayaran' => $request->input('metode_pembayaran'),
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ]);

                foreach ($spRows as $r) {
                    $sp = $r['sp'];
                    $qty = $r['qty'];
                    DB::table('transaksi_spareparts')->insert([
                        'transaksi_id'          => $id,
                        'sparepart_id'          => $sp->id,
                        'qty'                   => $qty,
                        'harga_modal_saat_jual' => $sp->harga_modal,
                        'harga_satuan'          => $sp->harga_jual,
                        'subtotal'              => $r['sub'],
                        'created_at'            => now(),
                        'updated_at'            => now(),
                    ]);
                    $stokBaru = $sp->stok - $qty;
                    DB::table('spareparts')->where('id', $sp->id)->update(['stok' => $stokBaru, 'updated_at' => now()]);
                    DB::table('stock_movements')->insert([
                        'sparepart_id'  => $sp->id,
                        'user_id'       => auth()->id(),
                        'jenis'         => 'keluar',
                        'qty_perubahan' => -$qty,
                        'stok_sebelum'  => $sp->stok,
                        'stok_sesudah'  => $stokBaru,
                        'referensi'     => $noInvoice,
                        'catatan'       => 'Penjualan Kasir POS',
                        'created_at'    => now(),
                        'updated_at'    => now(),
                    ]);
                }

                foreach ($jasaRows as $r) {
                    $js = $r['js'];
                    DB::table('transaksi_jasas')->insert([
                        'transaksi_id'   => $id,
                        'jasa_servis_id' => $js->id,
                        'nama_jasa'      => $js->nama_jasa,
                        'qty'            => $r['qty'],
                        'tarif_satuan'   => $js->tarif,
                        'subtotal'       => $r['sub'],
                        'created_at'     => now(),
                        'updated_at'     => now(),
                    ]);
                }

                if ($woId) {
                    DB::table('work_orders')->where('id', $woId)->update([
                        'status'          => 'lunas',
                        'tanggal_selesai' => now(),
                        'updated_at'      => now(),
                    ]);
                }

                return $id;
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['kasir' => $e->getMessage()]);
        }

        return redirect()->back()->with('success', 'Data berhasil disimpan & otomatis tersinkron lengkap ke laporan keuangan, stok, dan jasa Pembina.');
    }

    public function struk(int $id)
    {
        $trx = DB::table('transaksis')
            ->leftJoin('pelanggans', 'transaksis.pelanggan_id', '=', 'pelanggans.id')
            ->leftJoin('work_orders', 'transaksis.work_order_id', '=', 'work_orders.id')
            ->leftJoin('users', 'transaksis.user_id', '=', 'users.id')
            ->select('transaksis.*', 'pelanggans.nama as nama_pelanggan', 'work_orders.plat_nomor', 'work_orders.jenis_kendaraan', 'users.name as kasir_name')
            ->where('transaksis.id', $id)
            ->firstOrFail();

        $spareparts = DB::table('transaksi_spareparts')
            ->join('spareparts', 'transaksi_spareparts.sparepart_id', '=', 'spareparts.id')
            ->select('transaksi_spareparts.*', 'spareparts.kode_sku', 'spareparts.nama_sparepart')
            ->where('transaksi_id', $id)->get();

        $jasas = DB::table('transaksi_jasas')->where('transaksi_id', $id)->get();

        return view('admin.kasir.struk', compact('trx', 'spareparts', 'jasas'));
    }
}