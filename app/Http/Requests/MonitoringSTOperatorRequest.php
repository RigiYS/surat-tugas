<?php

namespace App\Http\Requests;

use App\Models\MonitoringAnggaran;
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
            'is_non_anggaran' => 'required_without:is_anggaran',
            'non_anggaran.tim_anggaran_id' => 'required_if:is_non_anggaran,==,1',
            'is_anggaran' => 'required_without:is_non_anggaran',
            'anggaran.tim_anggaran_id' => 'required_if:is_anggaran,==,1',
            'anggaran.nomor_akun_id' => 'required_if:is_anggaran,==,1',
            'anggaran.anggaran' => 'required_if:is_anggaran,==,1',
            'anggaran.realisasi' => 'required_if:is_anggaran,==,1',
            'anggaran.cara_bayar_id' => 'required_if:is_anggaran,==,1',
            'anggaran.note' => 'required_if:is_anggaran,==,1',
        ];
    }
}
