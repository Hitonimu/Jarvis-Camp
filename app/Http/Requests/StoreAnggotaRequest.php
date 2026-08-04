<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAnggotaRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama'           => ['required', 'string', 'max:255'],
            'no_hp'          => ['required', 'string', 'regex:/^(\+62|62|0)8[1-9][0-9]{7,11}$/'],
            'alamat'         => ['required', 'string'],
            'tanggal_daftar' => ['required', 'date', 'before_or_equal:today'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'nama.required'              => 'Nama wajib diisi.',
            'nama.max'                   => 'Nama maksimal 255 karakter.',
            'no_hp.required'             => 'Nomor HP wajib diisi.',
            'no_hp.regex'                => 'Format nomor HP tidak valid. Gunakan format Indonesia yang wajar (contoh: 081234567890).',
            'alamat.required'            => 'Alamat wajib diisi.',
            'tanggal_daftar.required'    => 'Tanggal daftar wajib diisi.',
            'tanggal_daftar.date'        => 'Tanggal daftar harus berupa tanggal yang valid.',
            'tanggal_daftar.before_or_equal' => 'Tanggal daftar tidak boleh di masa depan.',
        ];
    }
}
