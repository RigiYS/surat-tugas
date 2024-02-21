<?php

namespace App\Http\Controllers;

use App\Http\Requests\MonitoringTindakLanjutRequest;
use App\Models\MonitoringTindakLanjut;
use App\Models\UnitKerja;
use App\Models\UnitProvince;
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

        $unit = explode(':', $data['unit']);
        if (count($unit) != 2) {
            Log::error("Invalid Unit ID: " . $data['unit']);
            return response()->json(['error' => __('form.error')]);
        }
        $data[$unit[0]] = $unit[1];
        unset($data['unit']);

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

        $unit = explode(':', $data['unit']);
        if (count($unit) != 2) {
            Log::error("Invalid Unit ID: " . $data['unit']);
            return response()->json(['error' => __('form.error')]);
        }
        $data['unit_kerja_id'] = null;
        $data['unit_province_id'] = null;
        $data[$unit[0]] = $unit[1];
        unset($data['unit']);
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

    public function get_api_unit()
    {
        $keyword = request()->q ?? "";

        $kerja = UnitKerja::selectRaw('id, "unit_kerja_id" as type, name as text')->orderBy('name', 'ASC')->where('name', 'LIKE', "%{$keyword}%")->get()->toArray();
        $province = UnitProvince::selectRaw('id, "unit_province_id" as type, name as text')->orderBy('name', 'ASC')->where('name', 'LIKE', "%{$keyword}%")->get()->toArray();
        $data = array_merge($kerja, $province);

        return response()->json(['results' => $data]);
    }
}
