<?php

namespace App\Http\Controllers;

use App\Http\Requests\CaraBayarRequest;
use App\Models\CaraBayar;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CaraBayarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('cara-bayar.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('cara-bayar.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CaraBayarRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->user()->id;
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        try {
            CaraBayar::insert($data);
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
        $detail = CaraBayar::findOrFail($id);
        return view('cara-bayar.form', compact('detail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CaraBayarRequest $request, $id)
    {
        $detail = CaraBayar::findOrFail($id);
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
        $detail = CaraBayar::findOrFail($id);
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

        $data = CaraBayar::select('id', 'name as text')->orderBy('name', 'ASC')->where('name', 'LIKE', "%{$keyword}%")->get();

        return response()->json(['results' => $data]);
    }

    public function get_datatable(Request $request)
    {
        $carabayar = CaraBayar::with('user')->select('*')->skip($request->start)->take($request->length);
        $recordsFiltered = CaraBayar::select('*');
        if ((int) $request->order[0]['column'] > 0) {
            foreach ($request->order[0]['column'] as $i => $value) {
                $carabayar->orderBy($request->order[$i]['column'], $request->order[$i]['dir']);
            }
        }

        foreach ($request->columns as $key => $value) {
            if ($request->columns[$key]['searchable'] === "false" || $request->columns[$key]['searchable'] === false) continue;
            $carabayar->where($request->columns[$key]['name'], 'LIKE', "%{$request->search["value"]}%");
            $recordsFiltered->where($request->columns[$key]['name'], 'LIKE', "%{$request->search["value"]}%");
        }

        $recordsTotal = CaraBayar::count();

        $data = [];
        foreach ($carabayar->get() as $key => $value) {
            $data[] = [
                $request->start + $key + 1,
                $value->name,
                $value->user->name ?? "-",
                date('d-m-Y H:i:s', strtotime($value->created_at)),
                '<div class="btn-group">
                    <a href="#" class="text-warning btn-form-modal"
                        data-action="' . route('cara-bayar.update', $value->id) . '"
                        data-name="' . $value->name . '" data-toggle="tooltip"
                        data-original-title="Edit Cara Bayar">
                        <span class="fas fa-edit"></span>
                    </a>&nbsp;&nbsp;&nbsp;
                    <a href="#" class="text-danger delete-action-button"
                        data-action="' . route('cara-bayar.destroy', $value->id) . '"
                        data-name="' . $value->name . '" title="Hapus data cara-bayar"
                        data-socket-name="cara-bayar" data-toggle="tooltip" data-original-title="Delete Cara Bayar">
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
