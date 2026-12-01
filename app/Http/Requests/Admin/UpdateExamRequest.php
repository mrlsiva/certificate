<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\ValidatesExamQuestions;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateExamRequest extends FormRequest
{
    use ValidatesExamQuestions;

    public function authorize(): bool
    {
        return true;
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($this->input('discount_type') === 'percentage' && (float) $this->input('discount_value') > 100) {
                $validator->errors()->add('discount_value', 'Percentage discount cannot exceed 100.');
            }

            $this->validateQuestionOptions($validator);
        });
    }

    public function rules(): array
    {
        // Base rules first: validated() keeps the order of the first matching rule, and 'questions'
        // must come before the questions.* rules so questions are not reordered on save.
        return [
            'certificate_id' => ['required', 'exists:certificates,id'],
            'title' => ['required', 'string', 'max:255'],
            'short_description' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'actual_price' => ['required', 'numeric', 'min:0'],
            'discount_type' => ['required', 'in:none,flat,percentage'],
            'discount_value' => ['nullable', 'required_unless:discount_type,none', 'numeric', 'min:0'],
            'offer_label' => ['nullable', 'string', 'max:255'],
            'terms_conditions' => ['nullable', 'string'],
            'status' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:500'],
            'sections' => ['nullable', 'array'],
            'sections.*.id' => ['nullable', 'integer', 'exists:exam_sections,id'],
            'sections.*.title' => ['required_with:sections', 'string'],
            'sections.*.description' => ['nullable', 'string'],
            'questions' => ['nullable', 'array'],
            'questions.*.id' => ['nullable', 'integer', 'exists:exam_questions,id'],
            'questions.*.question' => ['required_with:questions', 'string'],
            'questions.*.answer' => ['nullable', 'string'],
        ] + $this->questionRules();
    }
}
