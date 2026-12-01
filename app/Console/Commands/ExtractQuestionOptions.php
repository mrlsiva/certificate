<?php

namespace App\Console\Commands;

use App\Models\ExamQuestion;
use Illuminate\Console\Command;

class ExtractQuestionOptions extends Command
{
    protected $signature = 'questions:extract-options {--dry-run : Show what would change without saving}';

    protected $description = 'Move A-D options written inside question text into the separate option fields';

    public function handle(): int
    {
        $updated = 0;
        $skipped = [];

        ExamQuestion::query()->whereNull('option_a')->orWhere('option_a', '')->each(function (ExamQuestion $q) use (&$updated, &$skipped) {
            $parsed = ExamQuestion::extractEmbeddedOptions($q->question, $q->answer);

            if (! $parsed || ! $parsed['correct_option']) {
                $skipped[] = $q->id.($parsed ? ' (correct answer not found)' : ' (no A-D options in text)');

                return;
            }

            $this->line("#{$q->id}: 4 options, correct = {$parsed['correct_option']}");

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
