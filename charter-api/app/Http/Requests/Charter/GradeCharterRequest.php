<?php

namespace App\Http\Requests\Charter;

use Illuminate\Foundation\Http\FormRequest;

class GradeCharterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'score' => ['required', 'numeric', 'min:0', 'max:5'],
            'general_feedback' => ['nullable', 'string'],
            'feedback_product' => ['nullable', 'string'],
        ];
    }
}