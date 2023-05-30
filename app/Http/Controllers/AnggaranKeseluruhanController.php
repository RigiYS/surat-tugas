<?php

namespace App\Http\Controllers;

use App\Http\Requests\AnggaranKeseluruhanRequest;
use App\Models\AnggaranKeseluruhan;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AnggaranKeseluruhanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('anggaran-keseluruhan.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('anggaran-keseluruhan.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AnggaranKeseluruhanRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->user()->id;
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        try {
            AnggaranKeseluruhan::insert($data);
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
        $detail = AnggaranKeseluruhan::findOrFail($id);
        return view('anggaran-keseluruhan.form', compact('detail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AnggaranKeseluruhanRequest $request, $id)
    {
        $detail = AnggaranKeseluruhan::findOrFail($id);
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
        $detail = AnggaranKeseluruhan::findOrFail($id);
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
        $anggaran_keseluruhan = AnggaranKeseluruhan::with('user')->select('*')->skip($request->start)->take($request->length);
        $recordsFiltered = AnggaranKeseluruhan::select('*');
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

        $recordsTotal = AnggaranKeseluruhan::count();

        $data = [];
        foreach ($anggaran_keseluruhan->get() as $key => $value) {
            $data[] = [
                $request->start + $key + 1,
                "Rp. " . number_format($value->anggaran, 0, ',', '.'),
                date('F', strtotime("2001-{$value->bulan}-01")),
                $value->user->name ?? "-",
                date('d-m-Y H:i:s', strtotime($value->created_at)),
                '<div class="btn-group">
                    <a href="#" class="text-warning btn-form-modal"
                        data-action="' . route('anggaran-keseluruhan.update', $value->id) . '"
                        data-anggaran="' . $value->anggaran . '" data-bulan="' . $value->bulan . '" data-toggle="tooltip"
                        data-original-title="Edit Anggaran Keseluruhan">
                        <span class="fas fa-edit"></span>
                    </a>&nbsp;&nbsp;&nbsp;
                    <a href="#" class="text-danger delete-action-button"
                        data-action="' . route('anggaran-keseluruhan.destroy', $value->id) . '"
                        data-name="' . $value->name . '" title="Hapus data anggaran keseluruhan"
                        data-socket-name="anggaran-keseluruhan" data-toggle="tooltip" 
                        data-original-title="Delete Anggaran Keseluruhan">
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
