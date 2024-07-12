<?php

namespace App\Http\Controllers;

use App\Helpers\FileHelper;
use App\Http\Requests\MonitoringSTOperatorRequest;
use App\Models\HariLibur;
use App\Models\MonitoringAnggaran;
use App\Models\Role;
use App\Models\MonitoringSTOperator;
use App\Models\MonitoringSTOperatorUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

use DB;
use Exception;

class MonitoringSTOperatorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('monitoring_st_operators.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('monitoring_st_operators.form');
    }

    /**
     *  Store a newly created resource in storage.
     */
    public function store(MonitoringSTOperatorRequest $request)
    {
        $data = $request->validated();
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        $users = $data['user_ids'];
        unset($data['user_ids']);

        $isUserExistInOtherData = $this->checkUserIsExistInTheDate($users, $data['start_date'], $data['end_date'], $data['is_anggaran'] ?? false, $data['is_non_anggaran'] ?? false);
        if ($isUserExistInOtherData) return response()->json(['message' => 'Some users are already in the other data'], 422);

        try {
            DB::beginTransaction();
            $data['file_undangan'] = FileHelper::upload_file($request, null, 'file_undangan');
            $data['file_st'] = FileHelper::upload_file($request, null, 'file_st');
            $monitoring_s_t_operator = MonitoringSTOperator::create($data);
            $insertUsers = [];

            foreach ($users as $user) {
                $insertUsers[] = [
                    'user_id' => $user,
                    'monitoring_s_t_operator_id' => $monitoring_s_t_operator->id
                ];
            }

            MonitoringSTOperatorUsers::insert($insertUsers);

            if (($data['is_non_anggaran'] ?? 0) == 1) {
                $data['non_anggaran']['monitoring_s_t_operator_id'] = $monitoring_s_t_operator->id;
                $data['non_anggaran']['type'] = MonitoringAnggaran::TYPE['NON ANGGARAN'];
                $data['non_anggaran']['created_at'] = date('Y-m-d H:i:s');
                $data['non_anggaran']['updated_at'] = date('Y-m-d H:i:s');
                MonitoringAnggaran::insert($data['non_anggaran']);
            }

            if (($data['is_anggaran'] ?? 0) == 1) {
                $data['anggaran']['monitoring_s_t_operator_id'] = $monitoring_s_t_operator->id;
                $data['anggaran']['type'] = MonitoringAnggaran::TYPE['ANGGARAN'];
                $data['anggaran']['created_at'] = date('Y-m-d H:i:s');
                $data['anggaran']['updated_at'] = date('Y-m-d H:i:s');
                MonitoringAnggaran::insert($data['anggaran']);
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollback();
            Log::error($e);
            return response()->json(['error' => __('form.error')]);
        }

        return response()->json(['success' => __('form.add_success')]);
    }

    public function show($id)
    {
        $data = MonitoringSTOperator::findOrFail($id);
        $data->load('anggaran_non_anggaran', 'anggaran_anggaran', 'anggaran_non_anggaran.tim_anggaran', 'anggaran_anggaran.tim_anggaran', 'anggaran_non_anggaran.nomor_akun', 'anggaran_anggaran.nomor_akun', 'anggaran_non_anggaran.cara_bayar', 'anggaran_anggaran.cara_bayar');

        return response()->json(['data' => $data]);
    }

    private function checkUserIsExistInTheDate($user_ids, $start_date, $end_date, $is_anggaran, $is_non_anggaran, $monitoring_s_t_operator_id = null)
    {
        $sts = MonitoringSTOperatorUsers::whereIn('user_id', $user_ids)->whereHas('monitoring_operator', function ($q) use ($start_date, $end_date, $monitoring_s_t_operator_id) {
            $q->whereRaw(DB::raw("('{$start_date}' BETWEEN start_date AND end_date
            OR '{$end_date}' BETWEEN start_date AND end_date
            OR start_date BETWEEN '{$start_date}' AND '{$end_date}'
            OR end_date BETWEEN '{$start_date}' AND '{$end_date}')"));
            if ($monitoring_s_t_operator_id != null) {
                $q->where('monitoring_s_t_operator_id', '!=', $monitoring_s_t_operator_id);
            }
        })->get();

        $isFound = false;
        if (count($sts) > 0) {
            $stIds = $sts->pluck('id');
            $isFound = MonitoringAnggaran::whereIn('monitoring_s_t_operator_id', $stIds)->where(function ($q) use ($is_anggaran, $is_non_anggaran) {
                $q->when($is_anggaran, function ($query) {
                    return $query->orWhere('type', MonitoringAnggaran::TYPE['NON_ANGGARAN']);
                });
                $q->when($is_non_anggaran, function ($query) {
                    return $query->orWhere('type', MonitoringAnggaran::TYPE['ANGGARAN']);
                });
            })->exists();
        }

        return $isFound;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $detail = MonitoringSTOperator::findOrFail($id);
        return view('monitoring_st_operators.form', compact('detail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MonitoringSTOperatorRequest $request, $id)
    {
        $monitoring_s_t_operator = MonitoringSTOperator::findOrFail($id);
        $data = $request->validated();
        $data['updated_at'] = date('Y-m-d H:i:s');

        $users = $data['user_ids'];
        unset($data['user_ids']);

        $isUserExistInOtherData = $this->checkUserIsExistInTheDate($users, $data['start_date'], $data['end_date'], $data['is_anggaran'] ?? false, $data['is_non_anggaran'] ?? false, $monitoring_s_t_operator->id);
        if ($isUserExistInOtherData) return response()->json(['message' => 'Some users are already in the other data'], 422);

        try {
            DB::beginTransaction();
            $data['file_undangan'] = FileHelper::upload_file($request, null, 'file_undangan');
            $data['file_st'] = FileHelper::upload_file($request, null, 'file_st');
            $monitoring_s_t_operator->update($data);
            $insertUsers = [];
            MonitoringSTOperatorUsers::where('monitoring_s_t_operator_id', $monitoring_s_t_operator->id)->delete();

            foreach ($users as $user) {
                $insertUsers[] = [
                    'user_id' => $user,
                    'monitoring_s_t_operator_id' => $monitoring_s_t_operator->id
                ];
            }

            MonitoringSTOperatorUsers::insert($insertUsers);

            if (!empty($data['is_non_anggaran'])) {
                $data['non_anggaran']['updated_at'] = date('Y-m-d H:i:s');
                MonitoringAnggaran::updateOrCreate(['monitoring_s_t_operator_id' => $monitoring_s_t_operator->id, 'type' => MonitoringAnggaran::TYPE['NON ANGGARAN']], $data['non_anggaran']);
            } else {
                MonitoringAnggaran::where('monitoring_s_t_operator_id', $monitoring_s_t_operator->id)->where('type', MonitoringAnggaran::TYPE['NON ANGGARAN'])->delete();
            }

            if (!empty($data['is_anggaran'])) {
                $data['anggaran']['updated_at'] = date('Y-m-d H:i:s');
                MonitoringAnggaran::updateOrCreate(['monitoring_s_t_operator_id' => $monitoring_s_t_operator->id, 'type' => MonitoringAnggaran::TYPE['ANGGARAN']], $data['anggaran']);
            } else {
                MonitoringAnggaran::where('monitoring_s_t_operator_id', $monitoring_s_t_operator->id)->where('type', MonitoringAnggaran::TYPE['ANGGARAN'])->delete();
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollback();
            Log::error($e);
            return response()->json(['error' => __('form.error')]);
        }

        return response()->json(['success' => __('form.update_success')]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $detail = MonitoringSTOperator::findOrFail($id);
        try {
            $detail->delete();
        } catch (Exception $e) {
            Log::error($e);
            return response()->json(['error' => __('form.error')]);
        }

        return response()->json(['success' => __('form.delete_success')]);
    }

    public function get_api()
    {
        $keyword = request()->q ?? "";
        $isWithoutKegiatan = request()->is_without_kegiatan == 1;
        $isWithoutAnggaran = request()->is_without_anggaran == 1;

        $data = MonitoringSTOperator::selectRaw('id, CONCAT(no_st, " - ", kegiatan) as text, start_date as `data-start_date`, end_date as `data-end_date`, kegiatan as `data-kegiatan`, lokasi as `data-lokasi`')
            ->orderBy('no_st', 'ASC')
            ->where(function ($q) use ($keyword) {
                $q->where("no_st", "LIKE", "%{$keyword}%");
                $q->orWhere("kegiatan", "LIKE", "%{$keyword}%");
            });

        if ($isWithoutKegiatan) {
            $data = $data->doesntHave('kegiatan');
        }
        if ($isWithoutAnggaran) {
            $data = $data->doesntHave('anggaran');
        }

        return response()->json(['results' => $data->get()]);
    }

    public function get_datatable(Request $request)
    {
        $start_date = $request->start;
        $end_date = $request->end;
        $user_id = $request->user_id;
        $hari_libur = HariLibur::whereBetween('tanggal', [$start_date, $end_date])->get();
        $monitoring_st_operators = MonitoringSTOperator::with('users', 'users.user')->select('*')
            ->where(function ($q) use ($start_date, $end_date) {
                $q->where(function ($q) use ($start_date, $end_date) {
                    $q->where('start_date', '>=', date('Y-m-d', strtotime($start_date)));
                    $q->where('start_date', '<=', date('Y-m-d', strtotime($end_date)));
                })->OrWhere(function ($q) use ($start_date, $end_date) {
                    $q->where('end_date', '>=', date('Y-m-d', strtotime($start_date)));
                    $q->where('end_date', '<=', date('Y-m-d', strtotime($end_date)));
                });
            });

        if (!empty($user_id) && $user_id != 'null') {
            $monitoring_st_operators->whereHas('users', function ($q) use ($user_id) {
                $q->where('user_id', $user_id);
            });
        }

        $data = [];
        foreach ($monitoring_st_operators->get() as $value) {
            $userIds = "";
            foreach ($value->users as $user) {
                $userIds .=  $user->user->id . ", ";
            }
            $userIds = substr($userIds, 0, -2);
            $userNames = "";
            foreach ($value->users as $user) {
                $userNames .=  $user->user->name . ", ";
            }
            $userNames = substr($userNames, 0, -2);
            $curdata = [
                'st_id' => $value->id,
                'title' => $value->kegiatan,
                'start_date' => $value->start_date,
                'end_date' => $value->end_date,
                'no_st' => $value->no_st,
                'kegiatan' => $value->kegiatan,
                'lokasi' => $value->lokasi,
                'user-ids' => $userIds,
                'user-names' => $userNames,
                'file_undangan' => $value->file_undangan,
                'file_st' => $value->file_st,
                'action' => route('monitoring-st-operators.update', $value->id),
                'delete_action' => route('monitoring-st-operators.destroy', $value->id),
            ];
            if ($value->start_date == $value->end_date) {
                $curdata['start'] = $value->start_date;
            } else {
                $curdata['start'] = $value->start_date . " 00:00:00";
                $curdata['end'] = $value->end_date . " 23:59:59";
            }
            $data[] = $curdata;
        }
        foreach ($hari_libur as $value) {
            $data[] = [
                'start' => $value->tanggal,
                'title' => $value->keterangan,
                'backgroundColor' => '#f44336',
                'borderColor' => '#ea0606',
            ];
        }

        return response()->json($data);
    }
}
