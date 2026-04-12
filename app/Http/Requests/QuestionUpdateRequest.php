<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QuestionUpdateRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'symptoms' => 'required|string|max:1000',
            'current_medications' => 'nullable|string|max:1000',
            'gender' => 'required|in:male,female',
            'height_ft' => 'required|numeric|min:1|max:8',
            'height_in' => 'required|numeric|min:0|max:11',
            'weight' => 'required|numeric|min:1|max:500',
            'goal_weight' => 'required|numeric|min:1|max:500',
        ];
    }
}
