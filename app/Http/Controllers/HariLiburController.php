<?php

namespace App\Http\Controllers;

use App\Http\Requests\HariLiburRequest;
use App\Models\HariLibur;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class HariLiburController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('hari-libur.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('hari-libur.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(HariLiburRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->user()->id;
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        try {
            HariLibur::insert($data);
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
        $detail = HariLibur::findOrFail($id);
        return view('hari-libur.form', compact('detail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(HariLiburRequest $request, $id)
    {
        $detail = HariLibur::findOrFail($id);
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
        $detail = HariLibur::findOrFail($id);
        try {
            $detail->delete();
        } catch (Exception $e) {
            Log::error($e);
            return response()->json(['error' => __('form.error')]);
        }

        return response()->json(['success' => __('form.delete_success')]);
    }

    public function check(Request $request)
    {
        $date1 = $request->date1;
        $date2 = $request->date2;

        $data = HariLibur::whereBetween('tanggal', [$date1, $date2])->first();

        return response()->json(['data' => $data]);
    }

    public function get_datatable(Request $request)
    {
        $harilibur = HariLibur::with('user')->select('*')->skip($request->start)->take($request->length);
        $recordsFiltered = HariLibur::select('*');
        if ((int) $request->order[0]['column'] > 0) {
            foreach ($request->order[0]['column'] as $i => $value) {
                $harilibur->orderBy($request->order[$i]['column'], $request->order[$i]['dir']);
            }
        }

        foreach ($request->columns as $key => $value) {
            if ($request->columns[$key]['searchable'] === "false" || $request->columns[$key]['searchable'] === false) continue;
            $harilibur->where($request->columns[$key]['name'], 'LIKE', "%{$request->search["value"]}%");
            $recordsFiltered->where($request->columns[$key]['name'], 'LIKE', "%{$request->search["value"]}%");
        }

        $recordsTotal = HariLibur::count();

        $data = [];
        foreach ($harilibur->get() as $key => $value) {
            $data[] = [
                $request->start + $key + 1,
                $value->tanggal,
                strlen($value->keterangan) > 60 ? substr($value->keterangan, 0, 61) . '...' : $value->keterangan,
                $value->user->name ?? "-",
                date('d-m-Y H:i:s', strtotime($value->created_at)),
                '<div class="btn-group">
                    <a href="#" class="text-warning btn-form-modal"
                        data-action="' . route('hari-libur.update', $value->id) . '"
                        data-tanggal="' . $value->tanggal . '" data-keterangan="' . $value->keterangan . '" data-toggle="tooltip"
                        data-original-title="Edit Hari Libur">
                        <span class="fas fa-edit"></span>
                    </a>&nbsp;&nbsp;&nbsp;
                    <a href="#" class="text-danger delete-action-button"
                        data-action="' . route('hari-libur.destroy', $value->id) . '"
                        data-name="' . $value->tanggal . '" title="Hapus data hari libur"
                        data-socket-name="hari-libur" data-toggle="tooltip" data-original-title="Delete Hari Libur">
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
