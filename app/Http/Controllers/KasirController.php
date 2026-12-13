<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\Keuangan;
use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    public function index()
    {
        $produks = Produk::where('stok', '>', 0)->orderBy('nama_produk')->get();
        $transaksis = Transaksi::with('detailTransaksis.produk')->latest()->take(10)->get();

        return view('kasir.index', compact('produks', 'transaksis'));
    }

    public function store(Request $request)
    {
        foreach (['harga_jual', 'harga_modal', 'stok', 'stok_minimum'] as $numField) {
            if (request()->has($numField) && request($numField) !== null) {
                request()->merge([$numField => preg_replace('/[^0-9]/', '', (string) request($numField))]);
            }
        }
        $validated = $request->validate([
            'nama_pelanggan'    => ['nullable', 'string', 'max:255'],
            'metode_pembayaran' => ['required', 'string', 'max:50'],
            'uang_diterima'     => ['required', 'integer', 'min:0'],
            'items'             => ['required', 'array', 'min:1'],
            'items.*.produk_id' => ['required', 'integer', 'exists:produks,id'],
            'items.*.qty'       => ['required', 'integer', 'min:1'],
        ]);

        try {
            $transaksi = DB::transaction(function () use ($validated) {
                $totalBayar = 0;
                $rows = [];

                foreach ($validated['items'] as $item) {
                    $produk = Produk::lockForUpdate()->findOrFail($item['produk_id']);
                    $qty = (int) $item['qty'];

                    if ($produk->stok < $qty) {
                        throw new \RuntimeException("Stok {$produk->nama_produk} tidak mencukupi (sisa {$produk->stok}).");
                    }

                    $subtotal = (int) $produk->harga_jual * $qty;
                    $totalBayar += $subtotal;

                    $rows[] = [
                        'produk'       => $produk,
                        'qty'          => $qty,
                        'harga_satuan' => (int) $produk->harga_jual,
                        'subtotal'     => $subtotal,
                    ];
                }

                $uangDiterima = (int) $validated['uang_diterima'];
                if ($uangDiterima < $totalBayar) {
                    throw new \RuntimeException('Uang diterima kurang dari total bayar.');
                }

                $noInvoice = 'INV-' . now()->format('YmdHis') . '-' . random_int(10, 99);
                $kembalian = $uangDiterima - $totalBayar;

                $trx = Transaksi::create([
                    'no_invoice'        => $noInvoice,
                    'nama_pelanggan'    => $validated['nama_pelanggan'] ?: 'Umum',
                    'total_bayar'       => $totalBayar,
                    'uang_diterima'     => $uangDiterima,
                    'kembalian'         => $kembalian,
                    'metode_pembayaran' => $validated['metode_pembayaran'],
                ]);

                foreach ($rows as $row) {
                    DetailTransaksi::create([
                        'transaksi_id' => $trx->id,
                        'produk_id'    => $row['produk']->id,
                        'qty'          => $row['qty'],
                        'harga_satuan' => $row['harga_satuan'],
                        'subtotal'     => $row['subtotal'],
                    ]);
                    $row['produk']->decrement('stok', $row['qty']);
                }

                Keuangan::create([
                    'tanggal'    => now()->toDateString(),
                    'tipe'       => 'pemasukan',
                    'kategori'   => 'Penjualan Kasir',
                    'nominal'    => $totalBayar,
                    'keterangan' => "Invoice {$noInvoice}",
                ]);

                return $trx;
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['kasir' => $e->getMessage()]);
        }

        return redirect()->route('kasir.index')
            ->with('success', "Transaksi {$transaksi->no_invoice} berhasil. Kembalian: Rp " . number_format($transaksi->kembalian, 0, ',', '.'));
    }
}