<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name_ar'       => ['required', 'string', 'max:255'],
            'description'   => ['nullable', 'string'],
            'price'         => ['required', 'numeric', 'gte:0'],
            'category_id'   => ['required', 'uuid', 'exists:categories,id'],
            'district_id'   => ['required', 'uuid', 'exists:districts,id'],
        ];
    }
}
