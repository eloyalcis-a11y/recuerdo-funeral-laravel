<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMemorialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:160'],
            'short_name' => ['nullable', 'string', 'max:80'],
            'funeral_home_name' => ['nullable', 'string', 'max:120'],
            'brand_name' => ['nullable', 'string', 'max:100'],
            'birth_year' => ['nullable', 'string', 'max:10'],
            'birth_place' => ['nullable', 'string', 'max:120'],
            'birth_date' => ['nullable', 'string', 'max:30'],
            'death_year' => ['nullable', 'string', 'max:10'],
            'death_place' => ['nullable', 'string', 'max:120'],
            'death_date' => ['nullable', 'string', 'max:30'],
            'age_text' => ['nullable', 'string', 'max:40'],
            'service_title' => ['nullable', 'string', 'max:180'],
            'service_city' => ['nullable', 'string', 'max:120'],
            'service_date' => ['nullable', 'string', 'max:30'],
            'service_time' => ['nullable', 'string', 'max:30'],
            'disposition_type' => ['nullable', 'string', 'max:80'],
            'disposition_place' => ['nullable', 'string', 'max:160'],
            'disposition_date' => ['nullable', 'string', 'max:30'],
            'short_url_label' => ['nullable', 'string', 'max:160'],
            'is_default' => ['nullable', 'boolean'],
        ];
    }
}
