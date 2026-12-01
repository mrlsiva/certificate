<?php

namespace App\Console\Commands;

use App\Models\ExamQuestion;
use Illuminate\Console\Command;

class ExtractQuestionOptions extends Command
{
    protected $signature = 'questions:extract-options {--dry-run : Show what would change without saving}';

    protected $description = 'Move A, B, C... options written inside question text into the separate option list';

    public function handle(): int
    {
        $updated = 0;
        $skipped = [];

        ExamQuestion::query()->get()->filter(fn (ExamQuestion $q) => empty($q->options))->each(function (ExamQuestion $q) use (&$updated, &$skipped) {
            $parsed = ExamQuestion::extractEmbeddedOptions($q->question, $q->answer);

            if (! $parsed || ! $parsed['correct_options']) {
                $skipped[] = $q->id.($parsed ? ' (correct answer not found)' : ' (no lettered options in text)');

                return;
            }

            $this->line(sprintf(
                '#%d: %d options, correct = %s%s',
                $q->id,
                count($parsed['options']),
                implode(', ', $parsed['correct_options']),
                $parsed['is_multiple'] ? ' (multiple answers)' : ''
            ));

            if (! $this->option('dry-run')) {
                $q->update($parsed);
            }
            $updated++;
        });

        $this->info(($this->option('dry-run') ? 'Would update ' : 'Updated ').$updated.' question(s).');

        if ($skipped) {
            $this->warn('Skipped: #'.implode(', #', $skipped));
        }

        return self::SUCCESS;
    }
}
