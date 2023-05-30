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
        $date = date('Y-m-d');
        $dinas = MonitoringSTOperator::with('users', 'users.user')->whereRaw(DB::raw("'$date' BETWEEN start_date AND end_date"))->get();

        $dokumen = MonitoringSTOperator::where('end_date', '<', date('Y-m-d'))->doesntHave('kegiatan')->count();

        $tim_anggaran = TimAnggaran::with([
            'anggaran' => function ($q) use ($date) {
                $q->where('month', date('n', strtotime($date)));
                $q->where('year', date('Y', strtotime($date)));
            }, 'monitoring_anggaran' => function ($q) use ($date) {
                $q->whereHas('monitoring_st_operator', function ($q) use ($date) {
                    $q->whereRaw(DB::raw("MONTH('$date') BETWEEN MONTH(start_date) AND MONTH(end_date)"));
                });
            },
        ])->get();

        $anggaran_keseluruhan = AnggaranKeseluruhan::where('bulan', date('n', strtotime($date)))->first();
        $realisasi = MonitoringAnggaran::whereHas('monitoring_st_operator', function ($q) use ($date) {
            $q->whereRaw(DB::raw("MONTH('$date') BETWEEN MONTH(start_date) AND MONTH(end_date)"));
        })->sum('realisasi');

        return view('dashboard', compact('dinas', 'dokumen', 'tim_anggaran', 'anggaran_keseluruhan', 'realisasi'));
    }
}
