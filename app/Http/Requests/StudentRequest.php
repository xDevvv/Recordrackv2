<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudentRequest extends FormRequest
{
    /** @return array<string, string> */
    public function messages(): array
    {
        return ['student_number.regex' => 'Enter the student number using digits only.'];
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $rules = ['student_number' => 'bail|required|string|max:64|regex:/\A[0-9]+\z/|unique:students', 'first_name' => 'required|string|max:120', 'middle_name' => 'nullable|string|max:120', 'last_name' => 'required|string|max:120', 'gender' => ['required', Rule::in(config('recordrack.genders'))]];
        foreach (config('recordrack.products') as $field => $product) {
            $rules[$field] = ['required', 'string', Rule::in($product['sizes'])];
        }

        return $rules;
    }
}
