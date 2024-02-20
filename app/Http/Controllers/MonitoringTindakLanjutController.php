<?php

namespace App\Http\Controllers;

use App\Http\Requests\MonitoringTindakLanjutRequest;
use App\Models\MonitoringTindakLanjut;
use Exception;
use Illuminate\Support\Facades\Log;

class MonitoringTindakLanjutController extends Controller
{
    public function index()
    {
        $monitorings = MonitoringTindakLanjut::all();

        return view('monitoring-tindak-lanjut.index', compact('monitorings'));
    }

    public function store(MonitoringTindakLanjutRequest $request)
    {
        $data = $request->validated();
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        try {
            MonitoringTindakLanjut::insert($data);
        } catch (Exception $e) {
            Log::error($e);
            return response()->json(['error' => __('form.error')]);
        }

        return response()->json(['success' => __('form.add_success')]);
    }

    public function update(MonitoringTindakLanjutRequest $request, $id)
    {
        $detail = MonitoringTindakLanjut::findOrFail($id);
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

    public function destroy($id)
    {
        $detail = MonitoringTindakLanjut::findOrFail($id);
        try {
            $detail->delete();
        } catch (Exception $e) {
            Log::error($e);
            return response()->json(['error' => __('form.error')]);
        }

        return response()->json(['success' => __('form.delete_success')]);
    }
}
