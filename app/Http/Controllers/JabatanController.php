<?php

namespace App\Http\Controllers;

use App\Http\Requests\JabatanRequest;
use App\Models\Jabatan;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class JabatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('jabatan.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('jabatan.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(JabatanRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->user()->id;
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        try {
            Jabatan::insert($data);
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
        $detail = Jabatan::findOrFail($id);
        return view('jabatan.form', compact('detail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(JabatanRequest $request, $id)
    {
        $detail = Jabatan::findOrFail($id);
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
        $detail = Jabatan::findOrFail($id);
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

        $data = Jabatan::select('id', 'name as text')->orderBy('name', 'ASC')->where('name', 'LIKE', "%{$keyword}%")->get();

        return response()->json(['results' => $data]);
    }

    public function get_datatable(Request $request)
    {
        $jabatan = Jabatan::with('user', 'unit_kerja')->select('*')->skip($request->start)->take($request->length);
        $recordsFiltered = Jabatan::select('*');
        if ((int) $request->order[0]['column'] > 0) {
            foreach ($request->order[0]['column'] as $i => $value) {
                $jabatan->orderBy($request->order[$i]['column'], $request->order[$i]['dir']);
            }
        }

        foreach ($request->columns as $key => $value) {
            if ($request->columns[$key]['searchable'] === "false" || $request->columns[$key]['searchable'] === false) continue;
            $jabatan->where($request->columns[$key]['name'], 'LIKE', "%{$request->search["value"]}%");
            $recordsFiltered->where($request->columns[$key]['name'], 'LIKE', "%{$request->search["value"]}%");
        }

        $recordsTotal = Jabatan::count();

        $data = [];
        foreach ($jabatan->get() as $key => $value) {
            $data[] = [
                $request->start + $key + 1,
                $value->name,
                $value->unit_kerja->name ?? '',
                $value->user->name ?? "-",
                date('d-m-Y H:i:s', strtotime($value->created_at)),
                '<div class="btn-group">
                    <a href="#" class="text-warning btn-form-modal"
                        data-action="' . route('jabatan.update', $value->id) . '"
                        data-name="' . $value->name . '" data-unit-kerja-id="' . $value->unit_kerja->id . '" data-unit-kerja-name="' . $value->unit_kerja->name . '" data-toggle="tooltip"
                        data-original-title="Edit Jabatan">
                        <span class="fas fa-edit"></span>
                    </a>&nbsp;&nbsp;&nbsp;
                    <a href="#" class="text-danger delete-action-button"
                        data-action="' . route('jabatan.destroy', $value->id) . '"
                        data-name="' . $value->name . '" title="Hapus data jabatan"
                        data-socket-name="jabatan" data-toggle="tooltip" 
                        data-original-title="Delete Jabatan">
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
