<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class UserUpdateRequest extends FormRequest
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
        $user_id = Request::segments()[1];

        return [
            'name' => 'required',
            'email' => 'required:unique:users,email,' . $user_id,
            'password' => 'nullable|confirmed',
            'phone' => 'required',
            'golongan' => 'required',
            'nip' => 'required',
            'jabatan_dalam_tim' => 'required',
            'roles' => 'required|array',
            'photo' => 'nullable|mimes:png,jpg,jpeg',
            'unit_kerja_id' => 'required',
            'status_pegawai' => 'required',
            'jabatan_id' => 'required',
        ];
    }
}
