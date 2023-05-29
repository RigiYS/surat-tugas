<?php

namespace App\Http\Controllers;

use App\Models\MonitoringSTOperator;
use Illuminate\Http\Request;

use DB;

class HomeController extends Controller
{
    public function home(Request $request)
    {
        $date = date('Y-m-d');
        $dinas = MonitoringSTOperator::with('users', 'users.user')->whereRaw(DB::raw("'$date' BETWEEN start_date AND end_date"))->get();

        $dokumen = MonitoringSTOperator::where('end_date', '<', date('Y-m-d'))->doesntHave('kegiatan')->count();

        return view('dashboard', compact('dinas', 'dokumen'));
    }
}
