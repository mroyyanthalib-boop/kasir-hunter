<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WorkOrderController extends Controller
{
    public function index(Request $request)
    {
        $plat = trim((string) $request->input('plat'));
        $query = DB::table('work_orders')
            ->leftJoin('pelanggans', 'work_orders.pelanggan_id', '=', 'pelanggans.id')
            ->leftJoin('mekaniks', 'work_orders.mekanik_id', '=', 'mekaniks.id')
            ->select('work_orders.*', 'pelanggans.nama as nama_pelanggan', 'mekaniks.nama as nama_mekanik')
            ->orderByDesc('work_orders.id');

        if ($plat !== '') {
            $query->where('work_orders.plat_nomor', 'like', "%{$plat}%");
        }

        $workOrders = $query->get();
        $pelanggans = DB::table('pelanggans')->orderBy('nama')->get();
        $mekaniks = DB::table('mekaniks')->where('is_active', true)->orderBy('nama')->get();

        return view('admin.work_orders.index', compact('workOrders', 'pelanggans', 'mekaniks', 'plat'));
    }

    public function store(Request $request)
    {
        // hg_resolve_mekanik_input: dukung pilih mekanik maupun ketik nama mekanik baru
        $inputMekanikNama = trim((string) ($request->input('mekanik_nama') ?? ''));
        if ($inputMekanikNama !== '') {
            $existingMek = \Illuminate\Support\Facades\DB::table('mekaniks')->where('nama', $inputMekanikNama)->first();
            if ($existingMek) {
                $resolvedMekanikId = $existingMek->id;
            } else {
                $insMek = ['nama' => $inputMekanikNama];
                if (\Illuminate\Support\Facades\Schema::hasColumn('mekaniks', 'created_at')) $insMek['created_at'] = now();
                if (\Illuminate\Support\Facades\Schema::hasColumn('mekaniks', 'updated_at')) $insMek['updated_at'] = now();
                $resolvedMekanikId = \Illuminate\Support\Facades\DB::table('mekaniks')->insertGetId($insMek);
            }
            $request->merge(['mekanik_id' => $resolvedMekanikId, 'nama_mekanik' => $inputMekanikNama, 'mekanik' => $inputMekanikNama]);
        }

        $v = $request->validate([
            'pelanggan_id'    => ['nullable', 'integer'],
            'mekanik_id'      => ['nullable', 'integer'],
            'plat_nomor'      => ['required', 'string', 'max:30'],
            'jenis_kendaraan' => ['required', 'string', 'max:120'],
            'keluhan'         => ['nullable', 'string'],
        ]);

        DB::table('work_orders')->insert([
            'no_wo'           => 'WO-' . now()->format('YmdHis') . '-' . random_int(10, 99),
            'pelanggan_id'    => $v['pelanggan_id'] ?? null,
            'mekanik_id'      => $v['mekanik_id'] ?? null,
            'plat_nomor'      => strtoupper(trim($v['plat_nomor'])),
            'jenis_kendaraan' => $v['jenis_kendaraan'],
            'keluhan'         => $v['keluhan'] ?? null,
            'status'          => 'antre',
            'tanggal_masuk'   => now(),
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        return back()->with('success', 'Work Order kendaraan berhasil dicatat.');
    }

    public function updateStatus(Request $request, int $id)
    {
        $v = $request->validate(['status' => ['required', 'in:antre,dikerjakan,selesai,lunas']]);
        $data = ['status' => $v['status'], 'updated_at' => now()];
        if (in_array($v['status'], ['selesai', 'lunas'], true)) {
            $data['tanggal_selesai'] = now();
        }
        DB::table('work_orders')->where('id', $id)->update($data);

        return back()->with('success', 'Status servis diperbarui.');
    }
}