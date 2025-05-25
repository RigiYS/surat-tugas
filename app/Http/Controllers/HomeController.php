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

        return view('dashboard', compact('dinas'));
    }

    public function data(Request $request)
    {
        $year = $request->year ?? date('Y');
        $tim_anggaran = TimAnggaran::with([
            'anggaran' => function ($q) use ($year) {
                $q->where('year', $year);
            }, 'monitoring_anggaran' => function ($q) use ($year) {
                $q->whereHas('monitoring_st_operator', function ($q) use ($year) {
                    $q->whereRaw(DB::raw("'$year' BETWEEN YEAR(start_date) AND YEAR(end_date)"));
                });
            },
        ])->get();

        $anggaran_keseluruhan = AnggaranKeseluruhan::where('tahun', $year)->first();
        $realisasi = MonitoringAnggaran::whereHas('monitoring_st_operator', function ($q) use ($year) {
            $q->whereRaw(DB::raw("'$year' BETWEEN YEAR(start_date) AND YEAR(end_date)"));
        })->sum('realisasi');

        $dokumen = MonitoringSTOperator::whereRaw('YEAR(start_date) = ?', $year)->orWhereRaw('YEAR(end_date) = ?', $year)->doesntHave('kegiatan')->count();

        $persentaseRekom = MonitoringTindakLanjut::selectRaw('SUM(rekom) as rekom, SUM(status_tl_s) as tl_s')->where('tahun_anggaran', $year)->first();

        return response()->json([
            'tim_anggaran' => $tim_anggaran,
            'anggaran_keseluruhan' => $anggaran_keseluruhan,
            'realisasi' => $realisasi,
            'persentaseRekom' => (($persentaseRekom->tl_s ?? 0) / (empty($persentaseRekom->rekom) ? 1 : $persentaseRekom->rekom)) * 100,
            'dokumen' => $dokumen,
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
