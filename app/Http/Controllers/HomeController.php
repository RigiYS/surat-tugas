<?php

namespace App\Http\Controllers;

use App\Models\AnggaranKeseluruhan;
use App\Models\MonitoringAnggaran;
use App\Models\MonitoringSTOperator;
use App\Models\TimAnggaran;
use Illuminate\Http\Request;

use DB;

class HomeController extends Controller
{
    public function home(Request $request)
    {
        $dinas = MonitoringSTOperator::with('users', 'users.user')->whereRaw(DB::raw("'" . date('Y-m-d') . "' BETWEEN start_date AND end_date"))->get();

        $dokumen = MonitoringSTOperator::where('end_date', '<', date('Y-m-d'))->doesntHave('kegiatan')->count();

        return view('dashboard', compact('dinas', 'dokumen'));
    }

    public function data(Request $request)
    {
        $year = $request->year ?? date('Y');
        $month = $request->month ?? date('m');
        $tim_anggaran = TimAnggaran::with([
            'anggaran' => function ($q) use ($year) {
                $q->where('year', $year);
            }, 'monitoring_anggaran' => function ($q) use ($month) {
                $q->whereHas('monitoring_st_operator', function ($q) use ($month) {
                    $q->whereRaw(DB::raw("'$month' BETWEEN MONTH(start_date) AND MONTH(end_date)"));
                });
            },
        ])->get();

        $anggaran_keseluruhan = AnggaranKeseluruhan::where('tahun', $year)->first();
        $realisasi = MonitoringAnggaran::whereHas('monitoring_st_operator', function ($q) use ($month) {
            $q->whereRaw(DB::raw("'$month' BETWEEN MONTH(start_date) AND MONTH(end_date)"));
        })->sum('realisasi');

        return response()->json([
            'tim_anggaran' => $tim_anggaran,
            'anggaran_keseluruhan' => $anggaran_keseluruhan,
            'realisasi' => $realisasi,
        ]);
    }
}
