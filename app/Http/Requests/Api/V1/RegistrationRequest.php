<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegistrationRequest extends FormRequest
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
            'email' => ['required', 'email', 'max:255', 'unique:users'],
            'first_name' => ['required', 'string', 'min:1', 'max:100'],
            'last_name' => ['required', 'string', 'min:1', 'max:100'],
            'password' => ['required', 'string', 'min:12', 'max:128', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'email_required',
            'email.email' => 'email_invalid',
            'email.max' => 'email_max_:max',
            'email.unique' => 'email_unique',
            'first_name.required' => 'first_name_required',
            'first_name.string' => 'first_name_string',
            'first_name.min' => 'first_name_min_:min',
            'first_name.max' => 'first_name_max_:max',
            'last_name.required' => 'last_name_required',
            'last_name.string' => 'last_name_string',
            'last_name.min' => 'last_name_min_:min',
            'last_name.max' => 'last_name_max_:max',
            'password.required' => 'password_required',
            'password.string' => 'password_string',
            'password.min' => 'password_min_:min',
            'password.max' => 'password_max_:max',
            'password.confirmed' => 'password_confirmed',
        ];
    }
}
