<?php

namespace App\Http\Requests\Admin;

use App\Models\Training;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TrainingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'short_description' => ['nullable', 'string', 'max:1000'],
            'description' => ['nullable', 'string'],
            'syllabus' => ['nullable', 'string'],
            'highlights' => ['nullable', 'string', 'max:3000'],
            'duration' => ['nullable', 'string', 'max:100'],
            'mode' => ['required', Rule::in(array_keys(Training::MODES))],
            'level' => ['nullable', 'string', 'max:100'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'offer_price' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'next_batch_date' => ['nullable', 'date'],
            'is_featured' => ['nullable', 'boolean'],
            'status' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'image.max' => 'The training image must not be larger than 4 MB.',
        ];
    }
}
