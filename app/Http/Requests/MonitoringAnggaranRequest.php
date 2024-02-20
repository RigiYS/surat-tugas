<?php

namespace App\Http\Requests;

use App\Models\MonitoringAnggaran;
use Illuminate\Foundation\Http\FormRequest;

class MonitoringAnggaranRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'monitoring_s_t_operator_id' => 'required',
            'type' => 'required',
            'tim_anggaran_id' => 'required',
            'nomor_akun_id' => 'required_if:type,!=,' . MonitoringAnggaran::TYPE['NON ANGGARAN'],
            'anggaran' => 'required_if:type,!=,' . MonitoringAnggaran::TYPE['NON ANGGARAN'],
            'realisasi' => 'required_if:type,!=,' . MonitoringAnggaran::TYPE['NON ANGGARAN'],
            'cara_bayar_id' => 'required_if:type,!=,' . MonitoringAnggaran::TYPE['NON ANGGARAN'],
            'note' => 'required_if:type,!=,' . MonitoringAnggaran::TYPE['NON ANGGARAN'],
        ];
    }
}
