<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServiceRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        // Slovenski decimalni zapis 39,90 pretvorimo v 39.90.
        if (is_string($this->input('cost'))) {
            $this->merge(['cost' => str_replace(',', '.', $this->input('cost'))]);
        }
    }

    public function rules(): array
    {
        return [
            'vehicle_id' => ['required', 'integer', 'exists:vehicles,id'],
            'title' => ['required', 'string', 'max:120'],
            'serviced_at' => ['required', 'date_format:Y-m-d', 'after_or_equal:1900-01-01', 'before_or_equal:today'],
            'cost' => ['bail', 'required', 'numeric', 'decimal:0,2', 'between:0,99999999.99'],
            'workshop' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
