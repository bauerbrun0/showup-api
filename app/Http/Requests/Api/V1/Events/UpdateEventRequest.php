<?php

namespace App\Http\Requests\Api\V1\Events;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Validator;

class UpdateEventRequest extends FormRequest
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
            'title' => ['sometimes', 'required', 'string', 'min:3', 'max:100'],
            'description' => ['sometimes', 'required', 'string', 'min:10', 'max:5000'],
            'location' => ['sometimes', 'required', 'string', 'min:2', 'max:255'],
            'start' => ['sometimes', 'required', 'date'],
            'end' => ['sometimes', 'required', 'date'],
            'capacity' => ['sometimes', 'nullable', 'integer', 'min:1'],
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
            'capacity.integer' => 'capacity_integer',
            'capacity.min' => 'capacity_min_:min',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                // return 422 if no field is provided
                if (empty($this->all())) {
                    $validator->errors()->add('body', 'body_at_least_one_field');

                    return;
                }

                // If an invalid start or end date field is provided,
                // it would break the code below
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $start = Carbon::parse($this->input('start') ?? $this->event->start);
                $end = Carbon::parse($this->input('end') ?? $this->event->end);

                if ($end->lessThanOrEqualTo($start)) {
                    $validator->errors()->add('end', 'end_after_or_equal');
                }

                // TODO: will also have to validate capacity when event booking feature is added
            },
        ];
    }
}
