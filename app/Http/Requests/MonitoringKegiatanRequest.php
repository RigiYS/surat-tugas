<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MonitoringKegiatanRequest extends FormRequest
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
            'tim_anggaran_id' => 'required',
            'monitoring_s_t_operator_id' => 'required',
            'file_kegiatan' => 'nullable|mimes:png,jpg,pdf',
            'file_rahasia' => 'nullable|mimes:png,jpg,pdf',
        ];
    }
}
