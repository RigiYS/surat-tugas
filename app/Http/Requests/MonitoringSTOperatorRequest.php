<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MonitoringSTOperatorRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'no_st' => 'required',
            'user_ids' => 'required|array',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'kegiatan' => 'required',
            'lokasi' => 'required',
            'file_undangan' => 'nullable|mimes:png,jpg,pdf',
            'file_st' => 'nullable|mimes:png,jpg,pdf',
        ];
    }
}
