<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CompanyRequest extends FormRequest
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
            'name' => ['required', 'string'],
            'edrpou' => ['required', 'string:10'],
            'address' => ['required', 'string'],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Поле name є обов\'язковим.',
            'edrpou.required' => 'Поле edrpou є обов\'язковим.',
            'edrpou.digits' => 'edrpou має містити рівно 10 цифр.',
            'address.required' => 'Поле address є обов\'язковим.',
        ];
    }
}
