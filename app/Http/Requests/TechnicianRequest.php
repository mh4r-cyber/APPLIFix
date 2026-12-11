<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TechnicianRequest extends FormRequest
{
    public const SPECIALIZATIONS = [
        'Refrigeration and cooling', 'Laundry appliances', 'Heating and air conditioning',
        'Ovens and ranges', 'General appliances',
    ];

    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255', Rule::unique('technicians', 'email')->whereNull('deleted_at')->ignore($id)],
            'specialization' => ['required', 'string', Rule::in(self::SPECIALIZATIONS)],
            'is_verified' => ['nullable', 'boolean'],
        ];
    }

    /** Unchecked checkbox = not sent = false. */
    public function technicianData(): array
    {
        return [...$this->safe()->except('is_verified'), 'is_verified' => $this->boolean('is_verified')];
    }
}
