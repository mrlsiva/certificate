<?php

namespace App\Http\Requests\Admin\Concerns;

use Illuminate\Validation\Validator;

trait ValidatesExamQuestions
{
    protected function questionRules(): array
    {
        return [
            'questions.*.topic' => ['nullable', 'string', 'max:255'],
            'questions.*.option_a' => ['nullable', 'string', 'max:2000'],
            'questions.*.option_b' => ['nullable', 'string', 'max:2000'],
            'questions.*.option_c' => ['nullable', 'string', 'max:2000'],
            'questions.*.option_d' => ['nullable', 'string', 'max:2000'],
            'questions.*.correct_option' => ['nullable', 'in:A,B,C,D'],
        ];
    }

    /**
     * Once any option is entered for a question, all four options and the correct answer are required.
     * Questions with no options at all stay valid (older plain Q&A entries).
     */
    protected function validateQuestionOptions(Validator $validator): void
    {
        $n = 0;

        foreach ((array) $this->input('questions', []) as $i => $question) {
            $n++;
            $options = [];
            foreach (['a', 'b', 'c', 'd'] as $key) {
                $options[$key] = trim((string) ($question['option_'.$key] ?? ''));
            }

            if (! array_filter($options, 'strlen')) {
                continue;
            }

            foreach ($options as $key => $value) {
                if ($value === '') {
                    $validator->errors()->add("questions.$i.option_$key", 'Option '.strtoupper($key).' is required for question '.$n.'.');
                }
            }

            if (blank($question['correct_option'] ?? null)) {
                $validator->errors()->add("questions.$i.correct_option", 'Select the correct answer for question '.$n.'.');
            }
        }
    }
}
