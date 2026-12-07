<?php

namespace App\Http\Requests\Frontend;

use App\Models\Training;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TrainingEnquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'training_id' => ['nullable', Rule::exists('trainings', 'id')->where('status', true)->whereNull('deleted_at')],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'preferred_mode' => ['nullable', Rule::in(array_keys(Training::MODES))],
            'message' => ['nullable', 'string', 'max:2000'],
            // Honeypot: real visitors never see or fill this field.
            'website' => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Please enter a valid phone number.',
            'training_id.exists' => 'Please choose a course from the list.',
        ];
    }

    public function attributes(): array
    {
        return [
            'training_id' => 'course',
            'preferred_mode' => 'preferred mode',
        ];
    }
}
