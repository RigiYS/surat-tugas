<?php

namespace App\Http\Controllers;

use App\Http\Requests\MonitoringAnggaranRequest;
use App\Http\Requests\MonitoringAnggaranStatusRequest;
use App\Models\MonitoringAnggaran;
use App\Models\TimAnggaranBulan;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MonitoringAnggaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('monitoring-anggaran.index');
    }

    /**
     * Display a listing of the resource.
     */
    public function index_user()
    {
        return view('monitoring-anggaran.index_user');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('monitoring-anggaran.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MonitoringAnggaranRequest $request)
    {
        $data = $request->validated();
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        try {
            MonitoringAnggaran::insert($data);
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
        $detail = MonitoringAnggaran::findOrFail($id);
        return view('monitoring-anggaran.form', compact('detail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MonitoringAnggaranRequest $request, $id)
    {
        $detail = MonitoringAnggaran::findOrFail($id);
        $detail->monitoring_s_t_operator_id = $request->monitoring_s_t_operator_id;
        $detail->type = $request->type;
        $detail->tim_anggaran_id = $request->tim_anggaran_id;
        $detail->nomor_akun_id = $request->nomor_akun_id;
        $detail->anggaran = $request->anggaran;
        $detail->realisasi = $request->realisasi;
        $detail->cara_bayar_id = $request->cara_bayar_id;
        $detail->note = $request->note;
        $detail->updated_at = date('Y-m-d H:i:s');

        try {
            $detail->save();
        } catch (Exception $e) {
            Log::error($e);
            return response()->json(['error' => __('form.error')]);
        }

        return response()->json(['success' => __('form.update_success')]);
    }

    public function update_status(MonitoringAnggaranStatusRequest $request, $id)
    {
        $detail = MonitoringAnggaran::findOrFail($id);
        $data = $request->validated();

        try {
            $detail->update($data);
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
        $detail = MonitoringAnggaran::findOrFail($id);
        try {
            $detail->delete();
        } catch (Exception $e) {
            Log::error($e);
            return response()->json(['error' => __('form.error')]);
        }

        return response()->json(['success' => __('form.delete_success')]);
    }

    public function get_datatable(Request $request)
    {
        $monitoring_anggaran = MonitoringAnggaran::with(['monitoring_st_operator', 'cara_bayar'])->select('*')->skip($request->start)->take($request->length);
        $recordsFiltered = MonitoringAnggaran::select('*');
        if ((int) $request->order[0]['column'] > 0) {
            foreach ($request->order[0]['column'] as $i => $value) {
                $monitoring_anggaran->orderBy($request->order[$i]['column'], $request->order[$i]['dir']);
            }
        } else {
            $monitoring_anggaran->orderBy("monitoring_s_t_operator_id", "DESC");
        }
        foreach ($request->columns as $key => $value) {
            if ($request->columns[$key]['searchable'] === "false" || $request->columns[$key]['searchable'] === false) continue;
            $monitoring_anggaran->where($request->columns[$key]['name'], 'LIKE', "%{$request->search["value"]}%");
            $recordsFiltered->where($request->columns[$key]['name'], 'LIKE', "%{$request->search["value"]}%");
        }

        if ($request->has('tim_anggaran_id')) {
            $tim_anggaran_id = $request->tim_anggaran_id;
            $monitoring_anggaran->whereHas('tim_anggaran', function ($q) use ($tim_anggaran_id) {
                $q->where('tim_anggaran_id', $tim_anggaran_id);
            });
            $recordsFiltered->whereHas('tim_anggaran', function ($q) use ($tim_anggaran_id) {
                $q->where('tim_anggaran_id', $tim_anggaran_id);
            });
        } else {
            return response()->json([
                "draw" => $request->draw,
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => []
            ]);
        }

        if ($request->has('tahun')) {
            $tahun = $request->tahun;
            $monitoring_anggaran->whereHas('monitoring_st_operator', function ($q) use ($tahun) {
                $q->whereRaw("(YEAR(start_date) = {$tahun} OR YEAR(end_date) = {$tahun})");
            });
            $recordsFiltered->whereHas('monitoring_st_operator', function ($q) use ($tahun) {
                $q->whereRaw("(YEAR(start_date) = {$tahun} OR YEAR(end_date) = {$tahun})");
            });
        }

        $recordsTotal = MonitoringAnggaran::count();

        $data = [];
        foreach ($monitoring_anggaran->get() as $key => $value) {
            $btn_undangan = $value->monitoring_st_operator->file_undangan ? "<a target='_blank' class='btn btn-sm btn-info mb-0' href='" . asset('storage/file_undangan/' . $value->monitoring_st_operator->file_undangan) . "'><span class='fa fa-download'></span></a>" : '';
            $btn_st = $value->monitoring_st_operator->file_st ? "<a target='_blank' class='btn btn-sm btn-info mb-0' href='" . asset('storage/file_st/' . $value->monitoring_st_operator->file_st) . "'><span class='fa fa-download'></span></a>" : '';
            $btn_status_keuangan = !$value->status_keuangan ? ' |
            <a href="#" class="text-success btn-status-keuangan" data-id="' . $value->id . '">
                Penyelesaian Keuangan
            </a>' : '';
            $btn_kppn_sp2d = !$value->kppn_sp2d ? '|
            <a href="#" class="text-success btn-kppn_sp2d" data-id="' . $value->id . '">
                KPPN SP2D
            </a>' : '';
            $data[] = [
                $request->start + $key + 1,
                $value->monitoring_st_operator->no_st,
                date('d-m-Y', strtotime($value->monitoring_st_operator->start_date)) . ' - ' . date('d-m-Y', strtotime($value->monitoring_st_operator->end_date)),
                $value->monitoring_st_operator->kegiatan,
                $value->monitoring_st_operator->lokasi,
                $value->anggaran ? number_format($value->anggaran, 0, ',', '.') : "-",
                $value->realisasi ? number_format($value->realisasi, 0, ',', '.') : "-",
                $value->cara_bayar->name ?? "-",
                $btn_undangan,
                $btn_st,
                $value->note,
                '<div class="btn-group">' . $btn_status_keuangan . $btn_kppn_sp2d . '</div>',
            ];
        }


        return response()->json([
            "draw" => $request->draw,
            "recordsTotal" => $recordsTotal,
            "recordsFiltered" => $recordsFiltered->count(),
            "data" => $data
        ]);
    }

    public function get_datatable_user(Request $request)
    {
        $monitoring_anggaran = MonitoringAnggaran::with(['monitoring_st_operator', 'cara_bayar'])->select('*')->skip($request->start)->take($request->length);
        $recordsFiltered = MonitoringAnggaran::select('*');
        if ((int) $request->order[0]['column'] > 0) {
            foreach ($request->order[0]['column'] as $i => $value) {
                $monitoring_anggaran->orderBy($request->order[$i]['column'], $request->order[$i]['dir']);
            }
        } else {
            $monitoring_anggaran->orderBy("id", "DESC");
        }
        foreach ($request->columns as $key => $value) {
            if ($request->columns[$key]['searchable'] === "false" || $request->columns[$key]['searchable'] === false) continue;
            $monitoring_anggaran->where($request->columns[$key]['name'], 'LIKE', "%{$request->search["value"]}%");
            $recordsFiltered->where($request->columns[$key]['name'], 'LIKE', "%{$request->search["value"]}%");
        }

        if ($request->has('tim_anggaran_id')) {
            $tim_anggaran_id = $request->tim_anggaran_id;
            $monitoring_anggaran->whereHas('tim_anggaran', function ($q) use ($tim_anggaran_id) {
                $q->where('tim_anggaran_id', $tim_anggaran_id);
            });
            $recordsFiltered->whereHas('tim_anggaran', function ($q) use ($tim_anggaran_id) {
                $q->where('tim_anggaran_id', $tim_anggaran_id);
            });
        } else {
            return response()->json([
                "draw" => $request->draw,
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => []
            ]);
        }

        $recordsTotal = MonitoringAnggaran::count();

        $data = [];
        foreach ($monitoring_anggaran->get() as $key => $value) {
            $btn_undangan = $value->monitoring_st_operator->file_undangan ? "<a target='_blank' class='btn btn-sm btn-info mb-0' href='" . asset('storage/file_undangan/' . $value->monitoring_st_operator->file_undangan) . "'><span class='fa fa-download'></span></a>" : '';
            $btn_st = $value->monitoring_st_operator->file_st ? "<a target='_blank' class='btn btn-sm btn-info mb-0' href='" . asset('storage/file_st/' . $value->monitoring_st_operator->file_st) . "'><span class='fa fa-download'></span></a>" : '';
            $status_keuangan = $value->status_keuangan ? '<span href="#" class="btn btn-sm btn-success">V</span>' : '<span href="#" class="btn btn-sm btn-warning">-</span>';
            $kppn_sp2d = $value->kppn_sp2d ? '<span href="#" class="btn btn-sm btn-success">V</span>' : '<span href="#" class="btn btn-sm btn-warning">-</span>';
            $data[] = [
                $request->start + $key + 1,
                $value->monitoring_st_operator->no_st,
                date('d-m-Y', strtotime($value->monitoring_st_operator->start_date)) . ' - ' . date('d-m-Y', strtotime($value->monitoring_st_operator->end_date)),
                $value->monitoring_st_operator->kegiatan,
                $value->monitoring_st_operator->lokasi,
                $value->anggaran ? number_format($value->anggaran, 0, ',', '.') : "-",
                $value->realisasi ? number_format($value->realisasi, 0, ',', '.') : "-",
                $value->cara_bayar->name ?? "-",
                $btn_undangan,
                $btn_st,
                $value->note,
                $status_keuangan,
                $kppn_sp2d,
            ];
        }

        return response()->json([
            "draw" => $request->draw,
            "recordsTotal" => $recordsTotal,
            "recordsFiltered" => $recordsFiltered->count(),
            "data" => $data
        ]);
    }

    public function get_info_per_pic(Request $request, $id)
    {
        $tahun = $request->get('tahun', date('Y'));
        $realisasi = MonitoringAnggaran::whereHas('tim_anggaran', function ($q) use ($id) {
            $q->where('id', $id);
        })->whereHas('monitoring_st_operator', function ($query) use ($tahun) {
            $query->whereRaw('YEAR(start_date) = ?', $tahun);
        })->sum('realisasi');

        $anggaran = TimAnggaranBulan::where('tim_anggaran_id', $id)->where('year', $tahun)->sum('anggaran');

        return response()->json(['realisasi' => $realisasi, 'anggaran' => $anggaran]);
    }
}
