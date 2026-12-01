<?php

namespace App\Http\Requests\Admin\Concerns;

use App\Models\ExamQuestion;
use Illuminate\Validation\Validator;

trait ValidatesExamQuestions
{
    protected function questionRules(): array
    {
        return [
            'questions.*.topic' => ['nullable', 'string', 'max:255'],
            'questions.*.options' => ['nullable', 'array', 'max:'.ExamQuestion::MAX_OPTIONS],
            'questions.*.options.*' => ['nullable', 'string', 'max:2000'],
            'questions.*.correct_options' => ['nullable', 'array'],
            'questions.*.correct_options.*' => ['string', 'in:'.implode(',', ExamQuestion::LETTERS)],
            'questions.*.is_multiple' => ['nullable', 'boolean'],
        ];
    }

    /**
     * When a question has options: 2-8 filled options, and the right number of correct answers
     * (exactly one for single-answer, at least two for multiple-answer).
     * Questions with no options at all stay valid (plain Q&A entries).
     */
    protected function validateQuestionOptions(Validator $validator): void
    {
        $n = 0;

        foreach ((array) $this->input('questions', []) as $i => $question) {
            $n++;
            $options = array_map(fn ($o) => trim((string) $o), array_values((array) ($question['options'] ?? [])));

            if (! array_filter($options, 'strlen')) {
                continue;
            }

            foreach ($options as $j => $value) {
                if ($value === '') {
                    $validator->errors()->add("questions.$i.options.$j", 'Option '.(ExamQuestion::LETTERS[$j] ?? $j + 1).' of question '.$n.' is empty. Fill it in or remove it.');
                }
            }

            if (count($options) < ExamQuestion::MIN_OPTIONS) {
                $validator->errors()->add("questions.$i.options", 'Question '.$n.' needs at least '.ExamQuestion::MIN_OPTIONS.' options.');
            }

            $validLetters = array_slice(ExamQuestion::LETTERS, 0, count($options));
            $correct = array_intersect(array_unique((array) ($question['correct_options'] ?? [])), $validLetters);
            $multiple = filter_var($question['is_multiple'] ?? false, FILTER_VALIDATE_BOOLEAN);

            if (! $correct) {
                $validator->errors()->add("questions.$i.correct_options", 'Mark the correct answer for question '.$n.'.');
            } elseif (! $multiple && count($correct) > 1) {
                $validator->errors()->add("questions.$i.correct_options", 'Question '.$n.' allows only one correct answer. Tick "Multiple answers" to allow more.');
            } elseif ($multiple && count($correct) < 2) {
                $validator->errors()->add("questions.$i.correct_options", 'Question '.$n.' is set to multiple answers: mark at least two correct options, or untick "Multiple answers".');
            }
        }
    }
}
