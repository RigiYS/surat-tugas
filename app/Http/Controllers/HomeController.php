<?php

namespace App\Http\Controllers;

use App\Helpers\FileHelper;
use App\Http\Requests\ProfileUpdateRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Models\AnggaranKeseluruhan;
use App\Models\MonitoringAnggaran;
use App\Models\MonitoringSTOperator;
use App\Models\MonitoringTindakLanjut;
use App\Models\TimAnggaran;
use App\Models\User;
use Illuminate\Http\Request;

use DB;
use Exception;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
    public function home(Request $request)
    {
        $dinas = MonitoringSTOperator::with('users', 'users.user')->whereRaw(DB::raw("'" . date('Y-m-d') . "' BETWEEN start_date AND end_date"))->get();

        $dokumen = MonitoringSTOperator::where('end_date', '<', date('Y-m-d'))->doesntHave('kegiatan')->count();

        $persentaseRekom = MonitoringTindakLanjut::selectRaw('SUM(rekom) as rekom, SUM(status_tl_s) as tl_s')->first();

        return view('dashboard', compact('dinas', 'dokumen', 'persentaseRekom'));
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

    public function profile_update(ProfileUpdateRequest $request)
    {
        $user = User::findOrFail(auth()->user()->id);
        $data = $request->validated();
        $data['updated_at'] = date('Y-m-d H:i:s');

        if ($data['password'] == null) {
            unset($data['password']);
        } else {
            $data['password'] = bcrypt($data['password']);
        }

        try {
            DB::beginTransaction();
            $user->update($data);
            DB::commit();
        } catch (Exception $e) {
            DB::rollback();
            Log::error($e);
            return response()->json(['error' => __('form.error')]);
        }

        return response()->json(['success' => __('form.update_success')]);

        return view('dashboard', compact('dinas', 'dokumen'));
    }
}
