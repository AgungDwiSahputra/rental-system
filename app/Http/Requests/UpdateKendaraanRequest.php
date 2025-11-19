<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKendaraanRequest extends FormRequest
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
        $kendaraanId = $this->route('kendaraan')->id_kendaraan;

        return [
            'merk' => 'required|string|max:255',
            'jenis' => 'required|string|max:255',
            'nama' => 'required|string|max:255',
            'nopol' => 'required|string|max:255|unique:m_kendaraan,nopol,'.$kendaraanId.',id_kendaraan',
        ];
    }

    public function messages(): array
    {
        return [
            'merk.required' => 'Merk kendaraan wajib diisi.',
            'jenis.required' => 'Jenis kendaraan wajib diisi.',
            'nama.required' => 'Nama kendaraan wajib diisi.',
            'nopol.required' => 'Nomor polisi wajib diisi.',
            'nopol.unique' => 'Nomor polisi sudah digunakan.',
        ];
    }
}
