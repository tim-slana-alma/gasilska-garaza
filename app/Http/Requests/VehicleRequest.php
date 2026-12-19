<?php

namespace App\Http\Requests;

use App\Models\Vehicle;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VehicleRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        foreach (['call_sign', 'registration'] as $field) {
            if (is_string($this->input($field))) {
                $this->merge([$field => mb_strtoupper($this->input($field))]);
            }
        }
    }

    public function rules(): array
    {
        // Pri urejanju se trenutna vrstica ne šteje kot dvojnik.
        $vehicle = $this->route('vehicle');

        return [
            'call_sign' => ['required', 'string', 'max:25', Rule::unique('vehicles')->ignore($vehicle)],
            'name' => ['required', 'string', 'max:100'],
            'registration' => ['required', 'string', 'max:20', Rule::unique('vehicles')->ignore($vehicle)],
            'year' => ['required', 'integer', 'between:1900,'.today()->year],
            'status' => ['required', Rule::in(array_keys(Vehicle::STATUSES))],
        ];
    }
}
