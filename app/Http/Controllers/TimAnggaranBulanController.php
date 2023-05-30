<?php

namespace App\Http\Controllers;

use App\Http\Requests\TimAnggaranBulanRequest;
use App\Models\TimAnggaranBulan;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TimAnggaranBulanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('tim-anggaran-bulans.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tim-anggaran-bulans.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TimAnggaranBulanRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->user()->id;
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        try {
            TimAnggaranBulan::insert($data);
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
        $detail = TimAnggaranBulan::findOrFail($id);
        return view('tim-anggaran-bulans.form', compact('detail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TimAnggaranBulanRequest $request, $id)
    {
        $detail = TimAnggaranBulan::findOrFail($id);
        $data = $request->validated();
        $data['updated_at'] = date('Y-m-d H:i:s');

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
        $detail = TimAnggaranBulan::findOrFail($id);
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
        $anggaran_keseluruhan = TimAnggaranBulan::with('user')->select('*')->skip($request->start)->take($request->length);
        $recordsFiltered = TimAnggaranBulan::select('*');
        if ((int) $request->order[0]['column'] > 0) {
            foreach ($request->order[0]['column'] as $i => $value) {
                $anggaran_keseluruhan->orderBy($request->order[$i]['column'], $request->order[$i]['dir']);
            }
        }

        foreach ($request->columns as $key => $value) {
            if ($request->columns[$key]['searchable'] === "false" || $request->columns[$key]['searchable'] === false) continue;
            $anggaran_keseluruhan->where($request->columns[$key]['name'], 'LIKE', "%{$request->search["value"]}%");
            $recordsFiltered->where($request->columns[$key]['name'], 'LIKE', "%{$request->search["value"]}%");
        }

        $recordsTotal = TimAnggaranBulan::count();

        $data = [];
        foreach ($anggaran_keseluruhan->get() as $key => $value) {
            $data[] = [
                $request->start + $key + 1,
                $value->tim_anggaran->name ?? "-",
                date('F', strtotime("2001-{$value->month}-01")),
                $value->year,
                "Rp. " . number_format($value->anggaran, 0, ',', '.'),
                $value->user->name ?? "-",
                date('d-m-Y H:i:s', strtotime($value->created_at)),
                '<div class="btn-group">
                    <a href="#" class="text-warning btn-form-modal"
                        data-action="' . route('tim-anggaran-bulans.update', $value->id) . '"
                        data-tim_anggaran_id="' . ($value->tim_anggaran->id ?? "") . '"
                        data-tim_anggaran_nama="' . ($value->tim_anggaran->name ?? "") . '"
                        data-anggaran="' . $value->anggaran . '" data-year="' . $value->year . '" 
                        data-month="' . $value->month . '" data-toggle="tooltip"
                        data-original-title="Edit Tim Anggaran">
                        <span class="fas fa-edit"></span>
                    </a>&nbsp;&nbsp;&nbsp;
                    <a href="#" class="text-danger delete-action-button"
                        data-action="' . route('tim-anggaran-bulans.destroy', $value->id) . '"
                        data-name="' . $value->name . '" title="Hapus data tim anggaran bulan"
                        data-socket-name="tim-anggaran-bulan" data-toggle="tooltip" data-original-title="Delete Tim Anggaran">
                        <span class="fas fa-trash"></span>
                    </a>
                </div>',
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
