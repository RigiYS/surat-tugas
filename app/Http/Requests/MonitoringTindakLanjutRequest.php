<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MonitoringTindakLanjutRequest extends FormRequest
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
            'unit' => 'nullable',
            'anggaran' => 'nullable',
            'tahun_anggaran' => 'nullable',
            'temuan' => 'nullable',
            'rekom' => 'nullable',
            'status_tl_s' => 'nullable',
            'status_tl_bs' => 'nullable',
            'status_tl_bd' => 'nullable',
            'status_tl_tptd' => 'nullable',
            'jumlah' => 'nullable',
            'setor' => 'nullable',
            'catatan' => 'nullable',
            'link_lha' => 'required',
        ];
    }
}
