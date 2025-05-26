<?php

namespace App\Http\Controllers;

use App\Helpers\FileHelper;
use App\Http\Requests\MonitoringKegiatanRequest;
use App\Models\MonitoringKegiatan;
use App\Models\MonitoringSTOperator;
use App\Models\Role;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

use DB;
use Exception;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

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
     * Display a listing of the resource.
     */
    public function uncomplete()
    {
        return view('monitoring-kegiatan.uncomplete');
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
            $data['file_rahasia'] = FileHelper::upload_file($request, null, 'file_rahasia');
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

        $monitoring_operator = MonitoringSTOperator::findOrFail($request->monitoring_s_t_operator_id);
        if (Gate::denies('form-monitoring-kegiatan', $monitoring_operator)) {
            return response()->json(['error' => 'You are not registered in this ST.'], 403);
        }

        try {
            $detail->file_kegiatan = FileHelper::upload_file($request, $detail->file_kegiatan, 'file_kegiatan');
            $detail->file_rahasia = FileHelper::upload_file($request, $detail->file_rahasia, 'file_rahasia');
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
        $roles = Role::where('user_id', $userId)->get();
        $is_inspectorat = false;
        $is_user = false;
        $month = $request->bulan ?? (int) date('m');
        $year = $request->tahun ?? (int) date('Y');

        foreach ($roles as $role) {
            if ($role->name === Role::TYPE['inspectorat'] || $role->name === Role::TYPE['operator']) {
                $is_inspectorat = true;
            } else if ($role->name === Role::TYPE['User']) {
                $is_user = true;
            }
        }

        $monitoring_kegiatan = MonitoringKegiatan::with(['monitoring_st_operator', 'tim_anggaran'])->select('*')->skip($request->start)->take($request->length);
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

        $monitoring_kegiatan->whereHas('monitoring_st_operator', function ($q) use ($year, $month, $userId, $is_inspectorat, $is_user) {
            if ($month) {
                $bulan = $month;
                $q->whereRaw(DB::raw("(MONTH(start_date) = {$bulan} OR MONTH(end_date) = {$bulan})"));
            }

            if ($year) {
                $tahun = $year;
                $q->whereRaw(DB::raw("(YEAR(start_date) = {$tahun} OR YEAR(end_date) = {$tahun})"));
            }

            if (!$is_inspectorat && $is_user) {
                $q->whereHas('users', function ($q) use ($userId) {
                    $q->where('user_id', $userId);
                });
            }
        });

        $recordsFiltered->whereHas('monitoring_st_operator', function ($q) use ($year, $month, $userId, $is_inspectorat, $is_user) {
            if ($month) {
                $bulan = $month;
                $q->whereRaw(DB::raw("(MONTH(start_date) = {$bulan} OR MONTH(end_date) = {$bulan})"));
            }

            if ($year) {
                $tahun = $year;
                $q->whereRaw(DB::raw("(YEAR(start_date) = {$tahun} OR YEAR(end_date) = {$tahun})"));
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
            $btn_rahasia = $value->file_rahasia ? "<a target='_blank' class='btn btn-sm btn-info mb-0' href='" . asset('storage/file_rahasia/' . $value->file_rahasia) . "'><span class='fa fa-lock'></span> LapKeg Rahasia</a>" : '';
            $btn_reupload = "<button class='btn btn-sm btn-warning mb-0 btn-form-modal' data-id='" . $value->id . "' data-tim_anggaran_id='" . $value->tim_anggaran_id . "' data-tim_anggaran_nama='" . $value->tim_anggaran->name . "' data-monitoring_s_t_operator_id='" . $value->monitoring_st_operator->id . "' data-monitoring_s_t_operator_no_st='" . $value->monitoring_st_operator->no_st . "' data-start_date='" . $value->monitoring_st_operator->start_date . "' data-end_date='" . $value->monitoring_st_operator->end_date . "' data-kegiatan='" . $value->monitoring_st_operator->kegiatan . "' data-lokasi='" . $value->monitoring_st_operator->lokasi . "' data-file_kegiatan='" . $value->file_kegiatan . "' data-file_rahasia='" . $value->file_rahasia . "' data-action='" . route('monitoring-kegiatans.update', $value->id) . "'><span class='fa fa-undo'></span></button>";
            $data[] = [
                $request->start + $key + 1,
                $value->monitoring_st_operator->no_st,
                date('d-m-Y', strtotime($value->monitoring_st_operator->start_date)),
                date('d-m-Y', strtotime($value->monitoring_st_operator->end_date)),
                $value->monitoring_st_operator->kegiatan,
                '<div class="btn-group">' . $btn_undangan . $btn_st . $btn_kegiatan . $btn_rahasia . $btn_reupload . '</div>',
            ];
        }

        return response()->json([
            "draw" => $request->draw,
            "recordsTotal" => $recordsTotal,
            "recordsFiltered" => $recordsFiltered->count(),
            "data" => $data
        ]);
    }

    public function get_datatable_without(Request $request)
    {
        $userId = auth()->user()->id;
        $tahun = $request->tahun ?? (int) date('Y');

        $monitoring_kegiatan = MonitoringSTOperator::with('kegiatan')->whereRaw("DATEDIFF('" . Carbon::now() . "', end_date) > 10")
            ->where(function ($query) use ($request) {
                $query->whereRaw('YEAR(end_date) = ?', $request->tahun)
                    ->orWhereRaw('YEAR(start_date) = ?', $request->tahun);
            })
            ->whereHas('users', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->doesntHave('kegiatan')
            ->whereRaw(DB::raw("(YEAR(start_date) = {$tahun} OR YEAR(end_date) = {$tahun})"))
            ->skip($request->start)->take($request->length);

        $recordsFiltered = MonitoringSTOperator::whereRaw("DATEDIFF('" . Carbon::now() . "', end_date) > 10")
            ->where(function ($query) use ($request) {
                $query->whereRaw('YEAR(end_date) = ?', $request->tahun)
                    ->orWhereRaw('YEAR(start_date) = ?', $request->tahun);
            })
            ->whereHas('users', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->doesntHave('kegiatan')
            ->whereRaw(DB::raw("(YEAR(start_date) = {$tahun} OR YEAR(end_date) = {$tahun})"));

        if (!empty($request->order)) {
            foreach ($request->order as $i => $value) {
            if ($request->columns[$i]['orderable'] === "false" || $request->columns[$i]['orderable'] === false) continue;
                $monitoring_kegiatan->orderBy($request->columns[$request->order[$i]['column']]['data'], $request->order[$i]['dir']);
            }
        }
        foreach ($request->columns as $key => $value) {
            if ($request->columns[$key]['searchable'] === "false" || $request->columns[$key]['searchable'] === false) continue;
            $monitoring_kegiatan->where($request->columns[$key]['name'], 'LIKE', "%{$request->search["value"]}%");
            $recordsFiltered->where($request->columns[$key]['name'], 'LIKE', "%{$request->search["value"]}%");
        }


        $recordsTotal = MonitoringSTOperator::whereRaw("DATEDIFF('" . Carbon::now() . "', end_date) > 10")
            ->where(function ($query) use ($request) {
                $query->whereRaw('YEAR(end_date) = ?', $request->tahun)
                    ->orWhereRaw('YEAR(start_date) = ?', $request->tahun);
            })
            ->whereHas('users', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->doesntHave('kegiatan')
            ->whereRaw(DB::raw("(YEAR(start_date) = {$tahun} OR YEAR(end_date) = {$tahun})"))
            ->count();

        $data = [];
        foreach ($monitoring_kegiatan->get() as $key => $value) {
            $data[] = [
                'no' => $request->start + $key + 1,
                'no_st' => $value->no_st,
                'kegiatan' => $value->kegiatan,
                'start_date' => $value->start_date,
                'end_date' => $value->end_date,
            ];
        }

        return response()->json([
            "draw" => $request->draw,
            "recordsTotal" => $recordsTotal,
            "recordsFiltered" => $recordsFiltered->count(),
            "data" => $data
        ]);
    }

    public function downloadFiles(Request $request)
    {
        $userId = auth()->user()->id;
        $roles = Role::where('user_id', $userId)->get();
        $is_inspectorat = false;
        $is_user = false;
        $month = $request->bulan ?? (int) date('m');
        $year = $request->tahun ?? (int) date('Y');

        foreach ($roles as $role) {
            if ($role->name === Role::TYPE['inspectorat'] || $role->name === Role::TYPE['operator']) {
                $is_inspectorat = true;
            } else if ($role->name === Role::TYPE['User']) {
                $is_user = true;
            }
        }

        $monitoring_kegiatan = MonitoringKegiatan::with(['monitoring_st_operator', 'tim_anggaran']);

        $monitoring_kegiatan->whereHas('monitoring_st_operator', function ($q) use ($year, $month, $userId, $is_inspectorat, $is_user) {
            if ($month) {
                $bulan = $month;
                $q->whereRaw(DB::raw("(MONTH(start_date) = {$bulan} OR MONTH(end_date) = {$bulan})"));
            }

            if ($year) {
                $tahun = $year;
                $q->whereRaw(DB::raw("(YEAR(start_date) = {$tahun} OR YEAR(end_date) = {$tahun})"));
            }

            if (!$is_inspectorat && $is_user) {
                $q->whereHas('users', function ($q) use ($userId) {
                    $q->where('user_id', $userId);
                });
            }
        });

        if ($request->tim_anggaran_id != 'null') {
            $monitoring_kegiatan->where('tim_anggaran_id', $request->tim_anggaran_id);
        }

        $file_paths = $monitoring_kegiatan->get();

        $zip = new \ZipArchive();
        $fileName = 'file-kegiatan.zip';

        FileHelper::delete_file($fileName, '');

        if ($zip->open(public_path('storage/' . $fileName), \ZipArchive::CREATE) == TRUE) {
            foreach ($file_paths as $key => $data) {
                $value = $data->file_kegiatan;
                if (!empty($value)) {
                    $ext = pathinfo($value, PATHINFO_EXTENSION);
                    $relativeName = str_replace('/', '_', $data->monitoring_st_operator->no_st . '.' . $ext);
                    $zip->addFile(public_path('storage/file_kegiatan/' . $value), $relativeName);
                }
            }
            $zip->close();
        }

        return response()->download(public_path('storage/' . $fileName));
    }

    public function data(Request $request)
    {
        $userId = auth()->user()->id;

        $dokumen = MonitoringSTOperator::with('kegiatan')->whereRaw("DATEDIFF('" . Carbon::now() . "', end_date) > 10")
            ->where(function ($query) use ($request) {
                $query->whereRaw('YEAR(end_date) = ?', $request->tahun)
                    ->orWhereRaw('YEAR(start_date) = ?', $request->tahun);
            })
            ->whereHas('users', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })->doesntHave('kegiatan');

        $allDokumen  = MonitoringSTOperator::whereRaw("DATEDIFF('" . Carbon::now() . "', end_date) > 10")
            ->where(function ($query) use ($request) {
                $query->whereRaw('YEAR(end_date) = ?', $request->tahun)
                    ->orWhereRaw('YEAR(start_date) = ?', $request->tahun);
            })
            ->whereHas('users', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            });

        $dokumen = $dokumen->count();
        $allDokumen = $allDokumen->count();

        if (empty($allDokumen)) {
            $allDokumen = 1;
        }

        return [
            'percentageDokumen' => number_format(($allDokumen - $dokumen) / $allDokumen * 100, 3) . "%",
            'dokumen' => $dokumen,
        ];
    }
}
