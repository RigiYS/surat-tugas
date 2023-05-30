<?php

namespace App\Http\Controllers;

use App\Http\Requests\NomorAkunRequest;
use App\Models\NomorAkun;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NomorAkunController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('nomor-akun.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('nomor-akun.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NomorAkunRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->user()->id;
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        try {
            NomorAkun::insert($data);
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
        $detail = NomorAkun::findOrFail($id);
        return view('nomor-akun.form', compact('detail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(NomorAkunRequest $request, $id)
    {
        $detail = NomorAkun::findOrFail($id);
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
        $detail = NomorAkun::findOrFail($id);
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

        $data = NomorAkun::selectRaw('id, CONCAT(nomor, " - ", keterangan) as text')
            ->where('nomor', 'LIKE', "%{$keyword}%")
            ->orWhere('keterangan', 'LIKE', "%{$keyword}%")
            ->orderBy('nomor', 'ASC')
            ->get();

        return response()->json(['results' => $data]);
    }

    public function get_datatable(Request $request)
    {
        $nomorakun = NomorAkun::with('user')->select('*')->skip($request->start)->take($request->length);
        $recordsFiltered = NomorAkun::select('*');
        $recordsTotal = NomorAkun::count();
        if ((int) $request->order[0]['column'] > 0) {
            foreach ($request->order[0]['column'] as $i => $value) {
                $nomorakun->orderBy($request->order[$i]['column'], $request->order[$i]['dir']);
            }
        }

        foreach ($request->columns as $key => $value) {
            if ($request->columns[$key]['searchable'] === "false" || $request->columns[$key]['searchable'] === false) continue;
            $nomorakun->where($request->columns[$key]['name'], 'LIKE', "%{$request->search["value"]}%");
            $recordsFiltered->where($request->columns[$key]['name'], 'LIKE', "%{$request->search["value"]}%");
        }

        $data = [];
        foreach ($nomorakun->get() as $key => $value) {
            $data[] = [
                $request->start + $key + 1,
                $value->nomor,
                strlen($value->keterangan) > 60 ? substr($value->keterangan, 0, 61) . '...' : $value->keterangan,
                $value->user->name ?? "-",
                date('d-m-Y H:i:s', strtotime($value->created_at)),
                '<div class="btn-group">
                    <a href="#" class="text-warning btn-form-modal"
                        data-action="' . route('nomor-akun.update', $value->id) . '"
                        data-nomor="' . $value->nomor . '" data-keterangan="' . $value->keterangan . '" data-toggle="tooltip"
                        data-original-title="Edit Nomor Akun">
                        <span class="fas fa-edit"></span>
                    </a>&nbsp;&nbsp;&nbsp;
                    <a href="#" class="text-danger delete-action-button"
                        data-action="' . route('nomor-akun.destroy', $value->id) . '"
                        data-name="' . $value->nomor . '" title="Hapus data nomor-akun"
                        data-socket-name="nomor-akun" data-toggle="tooltip" data-original-title="Delete Nomor Akun">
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
