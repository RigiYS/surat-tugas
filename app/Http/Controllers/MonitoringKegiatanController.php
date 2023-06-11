<?php

namespace App\Http\Controllers;

use App\Helpers\FileHelper;
use App\Http\Requests\MonitoringKegiatanRequest;
use App\Models\MonitoringKegiatan;
use App\Models\MonitoringSTOperator;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

use DB;
use Exception;
use Illuminate\Support\Facades\Gate;

class MonitoringKegiatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('monitoring-kegiatan.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('monitoring-kegiatan.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MonitoringKegiatanRequest $request)
    {
        $data = $request->validated();
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        $monitoring_operator = MonitoringSTOperator::findOrFail($request->monitoring_s_t_operator_id);
        if (Gate::denies('form-monitoring-kegiatan', $monitoring_operator)) {
            return response()->json(['error' => 'You are not registered in this ST.', 403]);
        }

        try {
            $data['file_kegiatan'] = FileHelper::upload_file($request, null, 'file_kegiatan');
            MonitoringKegiatan::insert($data);
        } catch (Exception $e) {
            Log::error($e);
            return response()->json(['error' => __('form.error')]);
        }

        return response()->json(['success' => __('form.add_success')]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $detail = MonitoringKegiatan::findOrFail($id);
        return view('monitoring-kegiatan.form', compact('detail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MonitoringKegiatanRequest $request, $id)
    {
        $detail = MonitoringKegiatan::findOrFail($id);
        $detail->monitoring_s_t_operator_id = $request->monitoring_s_t_operator_id;
        $detail->updated_at = date('Y-m-d H:i:s');

        if (Gate::denies('form-monitoring-kegiatan', $detail->monitoring_st_operator->id)) {
            return response()->json(['error' => 'You are not registered in this ST.'], 403);
        }

        try {
            $data['file_kegiatan'] = FileHelper::upload_file($request, $detail->file_kegiatan, 'file_kegiatan');
            $detail->save();
        } catch (Exception $e) {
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
        $detail = MonitoringKegiatan::findOrFail($id);
        try {
            FileHelper::delete_file($detail->file_kegiatan, 'file_kegiatan');
            $detail->delete();
        } catch (Exception $e) {
            Log::error($e);
            return response()->json(['error' => __('form.error')]);
        }

        return response()->json(['success' => __('form.delete_success')]);
    }

    public function get_datatable(Request $request)
    {
        $userId = auth()->user()->id;
        $roles = Role::whereIn('name', [Role::TYPE['inspectorat'], Role::TYPE['User']])->where('user_id', $userId)->get();
        $is_inspectorat = false;
        $is_user = false;
        $month = $request->bulan ?? (int) date('m');

        foreach ($roles as $role) {
            if ($role->name === Role::TYPE['inspectorat']) {
                $is_inspectorat = true;
            } else if ($role->name === Role::TYPE['User']) {
                $is_user = true;
            }
        }

        $monitoring_kegiatan = MonitoringKegiatan::with(['monitoring_st_operator'])->select('*')->skip($request->start)->take($request->length);
        $recordsFiltered = MonitoringKegiatan::select('*');
        if ((int) $request->order[0]['column'] > 0) {
            foreach ($request->order[0]['column'] as $i => $value) {
                $monitoring_kegiatan->orderBy($request->order[$i]['column'], $request->order[$i]['dir']);
            }
        }
        foreach ($request->columns as $key => $value) {
            if ($request->columns[$key]['searchable'] === "false" || $request->columns[$key]['searchable'] === false) continue;
            $monitoring_kegiatan->where($request->columns[$key]['name'], 'LIKE', "%{$request->search["value"]}%");
            $recordsFiltered->where($request->columns[$key]['name'], 'LIKE', "%{$request->search["value"]}%");
        }

        $monitoring_kegiatan->whereHas('monitoring_st_operator', function ($q) use ($month, $userId, $is_inspectorat, $is_user) {
            if ($month) {
                $bulan = $month;
                $q->whereRaw(DB::raw("(MONTH(start_date) = {$bulan} OR MONTH(end_date) = {$bulan})"));
            }

            if (!$is_inspectorat && $is_user) {
                $q->whereHas('users', function ($q) use ($userId) {
                    $q->where('user_id', $userId);
                });
            }
        });

        $recordsFiltered->whereHas('monitoring_st_operator', function ($q) use ($month, $userId, $is_inspectorat, $is_user) {
            if ($month) {
                $bulan = $month;
                $q->whereRaw(DB::raw("(MONTH(start_date) = {$bulan} OR MONTH(end_date) = {$bulan})"));
            }

            if (!$is_inspectorat && $is_user) {
                $q->whereHas('users', function ($q) use ($userId) {
                    $q->where('user_id', $userId);
                });
            }
        });


        if ($request->tim_anggaran_id != 'null') {
            $monitoring_kegiatan->where('tim_anggaran_id', $request->tim_anggaran_id);
            $recordsFiltered->where('tim_anggaran_id', $request->tim_anggaran_id);
        }

        $recordsTotal = MonitoringKegiatan::count();

        $data = [];
        foreach ($monitoring_kegiatan->get() as $key => $value) {
            $btn_undangan = $value->monitoring_st_operator->file_undangan ? "<a target='_blank' class='btn btn-sm btn-info mb-0' href='" . asset('storage/file_undangan/' . $value->monitoring_st_operator->file_undangan) . "'><span class='fa fa-download'></span> Undangan</a>" : '';
            $btn_st = $value->monitoring_st_operator->file_st ? "<a target='_blank' class='btn btn-sm btn-info mb-0' href='" . asset('storage/file_st/' . $value->monitoring_st_operator->file_st) . "'><span class='fa fa-download'></span> ST</a>" : '';
            $btn_kegiatan = $value->file_kegiatan ? "<a target='_blank' class='btn btn-sm btn-info mb-0' href='" . asset('storage/file_kegiatan/' . $value->file_kegiatan) . "'><span class='fa fa-download'></span> LapKeg</a>" : '';
            $data[] = [
                $request->start + $key + 1,
                $value->monitoring_st_operator->no_st,
                date('d-m-Y', strtotime($value->monitoring_st_operator->start_date)),
                date('d-m-Y', strtotime($value->monitoring_st_operator->end_date)),
                $value->monitoring_st_operator->kegiatan,
                '<div class="btn-group">' . $btn_undangan . $btn_st . $btn_kegiatan . '</div>',
            ];
        }


        return response()->json([
            "draw" => $request->draw,
            "recordsTotal" => $recordsTotal,
            "recordsFiltered" => $recordsFiltered->count(),
            "data" => $data
        ]);
    }
}
