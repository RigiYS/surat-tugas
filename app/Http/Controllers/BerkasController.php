<?php

namespace App\Http\Controllers;

use App\Http\Requests\BerkasRequest;
use App\Models\Berkas;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BerkasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('berkas.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('berkas.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BerkasRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->user()->id;
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        try {
            Berkas::insert($data);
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
        $detail = Berkas::findOrFail($id);
        return view('berkas.form', compact('detail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BerkasRequest $request, $id)
    {
        $detail = Berkas::findOrFail($id);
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
        $detail = Berkas::findOrFail($id);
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
        $berkas = Berkas::with('user')->select('*')->skip($request->start)->take($request->length);
        $recordsFiltered = Berkas::select('*');
        if ((int) $request->order[0]['column'] > 0) {
            foreach ($request->order[0]['column'] as $i => $value) {
                $berkas->orderBy($request->order[$i]['column'], $request->order[$i]['dir']);
            }
        }

        foreach ($request->columns as $key => $value) {
            if ($request->columns[$key]['searchable'] === "false" || $request->columns[$key]['searchable'] === false) continue;
            $berkas->where($request->columns[$key]['name'], 'LIKE', "%{$request->search["value"]}%");
            $recordsFiltered->where($request->columns[$key]['name'], 'LIKE', "%{$request->search["value"]}%");
        }

        $recordsTotal = Berkas::count();

        $data = [];
        foreach ($berkas->get() as $key => $value) {
            $data[] = [
                $request->start + $key + 1,
                $value->name,
                strlen($value->description) > 60 ? substr($value->description, 0, 61) . '...' : $value->description,
                $value->user->name ?? "-",
                date('d-m-Y H:i:s', strtotime($value->created_at)),
                '<div class="btn-group">
                    <a href="#" class="text-warning btn-form-modal"
                        data-action="' . route('berkas.update', $value->id) . '"
                        data-name="' . $value->name . '" data-description="' . $value->description . '" data-toggle="tooltip"
                        data-original-title="Edit Berkas">
                        <span class="fas fa-edit"></span>
                    </a>&nbsp;&nbsp;&nbsp;
                    <a href="#" class="text-danger delete-action-button"
                        data-action="' . route('berkas.destroy', $value->id) . '"
                        data-name="' . $value->name . '" title="Hapus data berkas"
                        data-socket-name="berkas" data-toggle="tooltip" data-original-title="Delete Berkas">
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
