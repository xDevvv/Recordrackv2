<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DecisionRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return ['decision' => ['required', Rule::in(['approved', 'declined'])], 'section_id' => [Rule::requiredIf($this->input('decision') === 'approved' && $this->route('applicant') instanceof User && $this->route('applicant')->role === 'teacher'), 'nullable', 'integer']];
    }
}
