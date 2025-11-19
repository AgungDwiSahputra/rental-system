<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePenyewaanRequest extends FormRequest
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
            'id_titip' => 'required|exists:trans_titip,id_titip',
            'tgl_awal' => 'required|date',
            'tgl_berakhir' => 'required|date|after_or_equal:tgl_awal',
        ];
    }

    public function messages(): array
    {
        return [
            'id_titip.required' => 'Penitipan wajib dipilih.',
            'id_titip.exists' => 'Penitipan tidak ditemukan.',
            'tgl_awal.required' => 'Tanggal awal sewa wajib diisi.',
            'tgl_awal.date' => 'Tanggal awal sewa harus berformat tanggal yang valid.',
            'tgl_berakhir.required' => 'Tanggal berakhir sewa wajib diisi.',
            'tgl_berakhir.date' => 'Tanggal berakhir sewa harus berformat tanggal yang valid.',
            'tgl_berakhir.after_or_equal' => 'Tanggal berakhir sewa harus setelah atau sama dengan tanggal awal.',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $idTitip = $this->input('id_titip');
            $tglAwal = $this->input('tgl_awal');
            $tglBerakhir = $this->input('tgl_berakhir');
            $penyewaanId = $this->route('penyewaan')->id_sewa;

            if ($idTitip && $tglAwal && $tglBerakhir) {
                $overlapping = \App\Models\Penyewaan::where('id_titip', $idTitip)
                    ->where('id_sewa', '!=', $penyewaanId)
                    ->where(function ($query) use ($tglAwal, $tglBerakhir) {
                        $query->whereBetween('tgl_awal', [$tglAwal, $tglBerakhir])
                            ->orWhereBetween('tgl_berakhir', [$tglAwal, $tglBerakhir])
                            ->orWhere(function ($q) use ($tglAwal, $tglBerakhir) {
                                $q->where('tgl_awal', '<=', $tglAwal)
                                    ->where('tgl_berakhir', '>=', $tglBerakhir);
                            });
                    })
                    ->exists();

                if ($overlapping) {
                    $validator->errors()->add('overlap', 'Kendaraan ini sudah disewa pada periode tersebut.');
                }
            }
        });
    }
}
