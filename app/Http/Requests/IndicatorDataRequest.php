<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IndicatorDataRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && in_array(auth()->user()->role, ['admin', 'superadmin']);
    }

    public function rules(): array
    {
        return [
            'indicator_id'  => ['required', 'integer', 'exists:indicators,id'],
            'period_year'   => ['required', 'integer', 'min:2020', 'max:' . (date('Y') + 1)],
            'period_month'  => ['required', 'integer', 'min:1', 'max:12'],
            'numerator'     => ['required', 'numeric', 'min:0', 'max:9999999'],
            'denominator'   => ['required', 'numeric', 'min:0', 'max:9999999'],
            'notes'         => ['nullable', 'string', 'max:1000'],
            'data_source'   => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'indicator_id.required'  => 'Indikator wajib dipilih.',
            'indicator_id.exists'    => 'Indikator tidak valid.',
            'period_year.required'   => 'Tahun periode wajib diisi.',
            'period_month.required'  => 'Bulan periode wajib dipilih.',
            'numerator.required'     => 'Pembilang (numerator) wajib diisi.',
            'numerator.numeric'      => 'Pembilang harus berupa angka.',
            'denominator.required'   => 'Penyebut (denominator) wajib diisi.',
            'denominator.numeric'    => 'Penyebut harus berupa angka.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Sanitize inputs
        $this->merge([
            'notes'       => $this->notes ? strip_tags($this->notes) : null,
            'data_source' => $this->data_source ? strip_tags($this->data_source) : null,
        ]);
    }
}
