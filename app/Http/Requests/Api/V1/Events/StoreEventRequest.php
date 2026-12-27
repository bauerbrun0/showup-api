<?php

namespace App\Http\Requests\Api\V1\Events;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:3', 'max:100'],
            'description' => ['required', 'string', 'min:10', 'max:5000'],
            'location' => ['required', 'string', 'min:2', 'max:255'],
            'start' => ['required', 'date'],
            'end' => ['required', 'date', 'after_or_equal:start'],
            'capacity' => ['required', 'nullable', 'integer', 'min:1'],
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'title_required',
            'title.string' => 'title_string',
            'title.min' => 'title_min_:min',
            'title.max' => 'title_max_:max',
            'description.required' => 'description_required',
            'description.string' => 'description_string',
            'description.min' => 'description_min_:min',
            'description.max' => 'description_max_:max',
            'location.required' => 'location_required',
            'location.string' => 'location_string',
            'location.min' => 'location_min_:min',
            'location.max' => 'location_max_:max',
            'start.required' => 'start_required',
            'start.date' => 'start_date',
            'end.required' => 'end_required',
            'end.date' => 'end_date',
            'end.after_or_equal' => 'end_after_or_equal',
            'capacity.required' => 'capacity_required',
            'capacity.nullable' => 'capacity_nullable',
            'capacity.integer' => 'capacity_integer',
            'capacity.min' => 'capacity_min_:min',
        ];
    }
}
