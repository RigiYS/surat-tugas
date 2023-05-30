<?php

namespace App\Http\Controllers;

use App\Http\Requests\AsalSuratRequest;
use App\Models\AsalSurat;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AsalSuratController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('asal-surat.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('asal-surat.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AsalSuratRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->user()->id;
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        try {
            AsalSurat::insert($data);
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
        $detail = AsalSurat::findOrFail($id);
        return view('asal-surat.form', compact('detail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AsalSuratRequest $request, $id)
    {
        $detail = AsalSurat::findOrFail($id);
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
        $detail = AsalSurat::findOrFail($id);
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
        $asal_surat = AsalSurat::with('user')->select('*')->skip($request->start)->take($request->length);
        $recordsFiltered = AsalSurat::select('*');
        if ((int) $request->order[0]['column'] > 0) {
            foreach ($request->order[0]['column'] as $i => $value) {
                $asal_surat->orderBy($request->order[$i]['column'], $request->order[$i]['dir']);
            }
        }

        foreach ($request->columns as $key => $value) {
            if ($request->columns[$key]['searchable'] === "false" || $request->columns[$key]['searchable'] === false) continue;
            $asal_surat->where($request->columns[$key]['name'], 'LIKE', "%{$request->search["value"]}%");
            $recordsFiltered->where($request->columns[$key]['name'], 'LIKE', "%{$request->search["value"]}%");
        }

        $recordsTotal = AsalSurat::count();

        $data = [];
        foreach ($asal_surat->get() as $key => $value) {
            $data[] = [
                $request->start + $key + 1,
                $value->asal,
                $value->keterangan,
                $value->user->name ?? "-",
                date('d-m-Y H:i:s', strtotime($value->created_at)),
                '<div class="btn-group">
                    <a href="#" class="text-warning btn-form-modal"
                        data-action="' . route('asal-surat.update', $value->id) . '"
                        data-asal="' . $value->asal . '" data-keterangan="' . $value->keterangan . '" data-toggle="tooltip"
                        data-original-title="Edit Asal Surat">
                        <span class="fas fa-edit"></span>
                    </a>&nbsp;&nbsp;&nbsp;
                    <a href="#" class="text-danger delete-action-button"
                        data-action="' . route('asal-surat.destroy', $value->id) . '"
                        data-name="' . $value->name . '" title="Hapus data asal surat"
                        data-socket-name="asal-surat" data-toggle="tooltip" 
                        data-original-title="Delete Asal Surat">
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
