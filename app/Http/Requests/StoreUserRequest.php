<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreUserRequest extends FormRequest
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

    //predefined validation
    public function rules(): array
{
    if (array_is_list($this->all())) {
        return [
            '*.name' => 'required|string|max:255',
            '*.email' => 'required|email|unique:users,email',
            '*.password' => 'required|string|min:8',
            '*.phone' => 'nullable|string|max:20',
            '*.city' => 'nullable|string|max:255',
        ];
    }

    return [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:8',
        'phone' => 'required|string|max:20',
        'city' => 'nullable|string|max:255',
    ];
}


       public function messages(): array
{
    return [

        // Name
        'name.required' => 'Name is required.',
        '*.name.required' => 'Name is required.',
        'name.string' => 'Name must be a string.',
        '*.name.string' => 'Name must be a string.',
        'name.max' => 'Name cannot exceed 255 characters.',
        '*.name.max' => 'Name cannot exceed 255 characters.',

        // Email
        'email.required' => 'Email is required.',
        '*.email.required' => 'Email is required.',
        'email.email' => 'Please enter a valid email address.',
        '*.email.email' => 'Please enter a valid email address.',
        'email.unique' => 'This email already exists.',
        '*.email.unique' => 'This email already exists.',

        // Password
        'password.required' => 'Password is required.',
        '*.password.required' => 'Password is required.',
        'password.string' => 'Password must be a string.',
        '*.password.string' => 'Password must be a string.',
        'password.min' => 'Password must be at least 8 characters.',
        '*.password.min' => 'Password must be at least 8 characters.',

        // Phone
        'phone.string' => 'Phone number must be a string.',
        '*.phone.string' => 'Phone number must be a string.',
        'phone.max' => 'Phone number cannot exceed 20 characters.',
        '*.phone.max' => 'Phone number cannot exceed 20 characters.',

        // City
        'city.string' => 'City must be a string.',
        '*.city.string' => 'City must be a string.',
        'city.max' => 'City cannot exceed 255 characters.',
        '*.city.max' => 'City cannot exceed 255 characters.',
    ];
}


    protected function failedValidation(Validator $validator)
{
    throw new HttpResponseException(response()->json([
        'message' => 'Validation failed.',
        'errors' => $validator->errors()
    ], 422));
}


public function attributes(): array
{
    return [

        'phone' => 'Mobile Number',

        'city' => 'City Name',

    ];
}
}
