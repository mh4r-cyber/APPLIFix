<?php

namespace App\Http\Requests;

use App\Models\ServiceRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreServiceRequestRequest extends FormRequest
{
    public const APPLIANCES = ['Refrigerator', 'Washing Machine', 'Air Conditioner', 'Oven / Range', 'Dryer', 'Water Heater', 'Microwave'];
    public const TIME_SLOTS = ['08:00 AM - 10:00 AM', '10:00 AM - 12:00 PM', '01:00 PM - 03:00 PM', '03:00 PM - 05:00 PM'];

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'appliance_type' => ['required', 'string', Rule::in(self::APPLIANCES)],
            'brand_model' => ['required', 'string', 'max:255'],
            'serial_number' => ['nullable', 'string', 'max:100'],
            'service_type' => ['required', Rule::in(array_keys(ServiceRequest::SERVICE_TYPES))],
            'service_method' => ['required', Rule::in(array_keys(ServiceRequest::SERVICE_METHODS))],
            // Home service needs to know where to send the technician.
            'service_address' => ['nullable', 'required_if:service_method,home', 'string', 'min:10', 'max:255'],
            'landmark' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'preferred_date' => ['required', 'date', 'after_or_equal:today'],
            'preferred_time' => ['required', 'string', Rule::in(self::TIME_SLOTS)],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'attachments' => ['nullable', 'array', 'max:5'],
            'attachments.*' => ['file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'service_address.required_if' => 'Enter the address where the technician should go (house no., street, barangay, city).',
            'service_address.min' => 'Please enter a complete address (house no., street, barangay, city).',
        ];
    }
}
