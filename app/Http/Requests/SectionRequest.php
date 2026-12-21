<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SectionRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return ['grade' => 'required|integer|between:1,6', 'name' => ['required', 'string', 'max:100', Rule::unique('sections')->where('grade', $this->integer('grade'))]];
    }
}
