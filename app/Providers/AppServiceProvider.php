<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // spareparts_sku_autofill: pastikan kode_sku & harga_modal tidak pernah NULL
        if (class_exists(\App\Models\Sparepart::class)) {
            \App\Models\Sparepart::saving(function ($m) {
                if (empty($m->kode_sku)) {
                    $m->kode_sku = 'SP-' . strtoupper(substr(uniqid(), -6));
                }
                if ($m->harga_modal === null) {
                    $m->harga_modal = 0;
                }
                if ($m->stok === null) {
                    $m->stok = 0;
                }
            });
        }
        // stock_opnames_autofill: pastikan stok_sistem & stok_fisik selalu terisi sebelum insert
        if (class_exists(\App\Models\StockOpname::class)) {
            \App\Models\StockOpname::creating(function ($model) {
                $spId = $model->sparepart_id ?? request('sparepart_id');
                if ($model->stok_sistem === null) {
                    $model->stok_sistem = (int) \Illuminate\Support\Facades\DB::table('spareparts')->where('id', $spId)->value('stok');
                }
                if ($model->stok_fisik === null) {
                    $model->stok_fisik = (int) (request('stok_fisik') ?? ($model->stok_sistem + (int) ($model->selisih ?? 0)));
                }
            });
        }
        //
    }
}
