<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReportRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return ['grade' => 'sometimes|required|integer|between:1,6', 'section_id' => ['nullable', 'integer', Rule::exists('sections', 'id')->where('grade', $this->integer('grade', 1))], 'product' => ['sometimes', 'required', 'string', Rule::in(array_keys(config('recordrack.products')))]];
    }

    protected function getRedirectUrl(): string
    {
        return url('/reports');
    }
}
