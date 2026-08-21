<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAnggotaRequest extends FormRequest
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
            'nama'           => ['sometimes', 'string', 'max:255'],
            'no_hp'          => ['sometimes', 'string', 'regex:/^(\+62|62|0)8[1-9][0-9]{7,11}$/'],
            'alamat'         => ['sometimes', 'string'],
            'tanggal_daftar' => ['sometimes', 'date', 'before_or_equal:today'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'nama.max'                   => 'Nama maksimal 255 karakter.',
            'no_hp.regex'                => 'Format nomor HP tidak valid. Gunakan format Indonesia yang wajar (contoh: 081234567890).',
            'tanggal_daftar.date'        => 'Tanggal daftar harus berupa tanggal yang valid.',
            'tanggal_daftar.before_or_equal' => 'Tanggal daftar tidak boleh di masa depan.',
        ];
    }
}
