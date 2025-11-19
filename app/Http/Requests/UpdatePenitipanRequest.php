<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePenitipanRequest extends FormRequest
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
            'id_kendaraan' => 'required|exists:m_kendaraan,id_kendaraan',
            'tgl_titip' => 'required|date',
            'harga_sewa' => 'required|numeric|min:0',
            'tgl_berakhir' => 'nullable|date|after_or_equal:tgl_titip',
        ];
    }

    public function messages(): array
    {
        return [
            'id_kendaraan.required' => 'Kendaraan wajib dipilih.',
            'id_kendaraan.exists' => 'Kendaraan tidak ditemukan.',
            'tgl_titip.required' => 'Tanggal titip wajib diisi.',
            'tgl_titip.date' => 'Tanggal titip harus berformat tanggal yang valid.',
            'harga_sewa.required' => 'Harga sewa wajib diisi.',
            'harga_sewa.numeric' => 'Harga sewa harus berupa angka.',
            'harga_sewa.min' => 'Harga sewa tidak boleh negatif.',
            'tgl_berakhir.date' => 'Tanggal berakhir harus berformat tanggal yang valid.',
            'tgl_berakhir.after_or_equal' => 'Tanggal berakhir harus setelah atau sama dengan tanggal titip.',
        ];
    }
}
