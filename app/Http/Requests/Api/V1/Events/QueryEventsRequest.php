<?php

namespace App\Http\Requests\Api\V1\Events;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class QueryEventsRequest extends FormRequest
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
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
            'search_value' => ['sometimes', 'string', 'min:2', 'max:100'],
            'sort_direction' => ['sometimes', Rule::in(['asc', 'desc'])],
            'sort_by' => ['sometimes', Rule::in(['created_at', 'title', 'start'])],
            'past_events' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'page.integer' => 'page_integer',
            'page.min' => 'page_min_:min',
            'per_page.integer' => 'per_page_integer',
            'per_page.min' => 'per_page_min_:min',
            'per_page.max' => 'per_page_max_:max',
            'search_value.string' => 'search_value_string',
            'search_value.min' => 'search_value_min_:min',
            'search_value.max' => 'search_value_max_:max',
            'sort_direction.in' => 'sort_direction_in',
            'sort_by.in' => 'sort_by_in',
            'past_events.boolean' => 'past_events_boolean',
        ];
    }
}
