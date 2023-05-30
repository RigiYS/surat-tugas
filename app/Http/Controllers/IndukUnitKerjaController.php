<?php

namespace App\Http\Controllers;

use App\Http\Requests\IndukUnitKerjaRequest;
use App\Models\IndukUnitKerja;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class IndukUnitKerjaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('induk-unit-kerja.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('induk-unit-kerja.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(IndukUnitKerjaRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->user()->id;
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        try {
            IndukUnitKerja::insert($data);
        } catch (Exception $e) {
            Log::error($e);
            return response()->json(['error' => __('form.error')]);
        }

        return response()->json(['success' => __('form.add_success')]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(IndukUnitKerja $indukUnitKerja)
    {
        return view('induk-unit-kerja.form', compact('indukUnitKerja'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(IndukUnitKerjaRequest $request, IndukUnitKerja $indukUnitKerja)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->user()->id;
        $data['updated_at'] = date('Y-m-d H:i:s');

        try {
            $indukUnitKerja->update($data);
        } catch (Exception $e) {
            Log::error($e);
            return response()->json(['error' => __('form.error')]);
        }

        return response()->json(['success' => __('form.update_success')]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(IndukUnitKerja $indukUnitKerja)
    {
        try {
            $indukUnitKerja->delete();
        } catch (Exception $e) {
            Log::error($e);
            return response()->json(['error' => __('form.error')]);
        }

        return response()->json(['success' => __('form.delete_success')]);
    }

    public function get_api()
    {
        $keyword = request()->q ?? "";

        $data = IndukUnitKerja::select('id', 'name as text')->orderBy('name', 'ASC')->where('name', 'LIKE', "%{$keyword}%")->get();

        return response()->json(['results' => $data]);
    }

    public function get_datatable(Request $request)
    {
        $induk_unit_kerja = IndukUnitKerja::with('user')->select('*')->skip($request->start)->take($request->length);
        $recordsFiltered = IndukUnitKerja::select('*');
        if ((int) $request->order[0]['column'] > 0) {
            foreach ($request->order[0]['column'] as $i => $value) {
                $induk_unit_kerja->orderBy($request->order[$i]['column'], $request->order[$i]['dir']);
            }
        }

        foreach ($request->columns as $key => $value) {
            if ($request->columns[$key]['searchable'] === "false" || $request->columns[$key]['searchable'] === false) continue;
            $induk_unit_kerja->where($request->columns[$key]['name'], 'LIKE', "%{$request->search["value"]}%");
            $recordsFiltered->where($request->columns[$key]['name'], 'LIKE', "%{$request->search["value"]}%");
        }

        $recordsTotal = IndukUnitKerja::count();

        $data = [];
        foreach ($induk_unit_kerja->get() as $key => $value) {
            $data[] = [
                $request->start + $key + 1,
                $value->name,
                $value->user->name ?? "-",
                date('d-m-Y H:i:s', strtotime($value->created_at)),
                '<div class="btn-group">
                    <a href="#" class="text-warning btn-form-modal"
                        data-action="' . route('induk-unit-kerja.update', $value->id) . '"
                        data-name="' . $value->name . '" data-toggle="tooltip"
                        data-original-title="Edit Induk Unit Kerja">
                        <span class="fas fa-edit"></span>
                    </a>&nbsp;&nbsp;&nbsp;
                    <a href="#" class="text-danger delete-action-button"
                        data-action="' . route('induk-unit-kerja.destroy', $value->id) . '"
                        data-name="' . $value->name . '" title="Hapus data induk kerja"
                        data-socket-name="induk-unit-kerja" data-toggle="tooltip" 
                        data-original-title="Delete Induk Unit Kerja">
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
