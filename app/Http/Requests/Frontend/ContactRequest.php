<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'form_context' => ['required', 'in:faq,contact'],
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'phone' => [
                'nullable',
                'string',
                'digits:10',
                Rule::requiredIf(fn () => $this->input('form_context') === 'contact'),
            ],
            'message' => ['required', 'string', 'max:5000'],
        ];
    }
}
