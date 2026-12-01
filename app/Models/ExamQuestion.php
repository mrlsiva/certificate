<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamQuestion extends Model
{
    use HasFactory;

    /** Options are lettered by position: first option is A, second B, ... */
    public const LETTERS = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];

    public const MIN_OPTIONS = 2;

    public const MAX_OPTIONS = 8;

    protected $fillable = [
        'exam_id',
        'question',
        'topic',
        'options',
        'correct_options',
        'is_multiple',
        'answer',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'options' => 'array',
            'correct_options' => 'array',
            'is_multiple' => 'boolean',
        ];
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function votes(): HasMany
    {
        return $this->hasMany(ExamQuestionVote::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(ExamQuestionComment::class)->latest();
    }

    /** URL slug from the first words of the question, e.g. "company-plans-to-use-amazon-snowball-edge". */
    public function slug(): string
    {
        $words = preg_split('/\s+/', trim(strip_tags($this->question)));
        $stop = ['a', 'an', 'the', 'is', 'are', 'of', 'to', 'for', 'and', 'or', 'in', 'on', 'with', 'which', 'what'];
        $kept = array_filter($words, fn ($w) => ! in_array(mb_strtolower(trim($w, '.,?:;()"\'')), $stop, true));

        return \Illuminate\Support\Str::limit(\Illuminate\Support\Str::slug(implode(' ', array_slice($kept, 0, 9))), 80, '') ?: 'question';
    }

    /** Public, indexable page for this question. */
    public function url(?Exam $exam = null): string
    {
        return route('exams.questions.show', [$exam ?? $this->exam, $this->id, $this->slug()]);
    }

    /** Plain-text version of the explanation (for meta tags and structured data). */
    public function explanationText(): ?string
    {
        $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $this->answer), ENT_QUOTES | ENT_HTML5, 'UTF-8')));

        return $text === '' ? null : $text;
    }

    /**
     * Options keyed by letter, e.g. ['A' => '...', 'B' => '...'].
     */
    public function lettered(): array
    {
        $result = [];
        foreach (array_values($this->options ?? []) as $i => $text) {
            if (isset(self::LETTERS[$i])) {
                $result[self::LETTERS[$i]] = $text;
            }
        }

        return $result;
    }

    /** Correct letters that point at an existing option, sorted: ['A', 'E']. */
    public function correctLetters(): array
    {
        $valid = array_keys($this->lettered());
        $letters = array_values(array_intersect(array_unique($this->correct_options ?? []), $valid));
        sort($letters);

        return $letters;
    }

    /** "AE" style key used to compare answers and group votes. */
    public function correctKey(): string
    {
        return implode('', $this->correctLetters());
    }

    /** How many options the customer must pick. */
    public function requiredSelections(): int
    {
        return $this->is_multiple ? max(count($this->correctLetters()), 1) : 1;
    }

    public function hasOptions(): bool
    {
        return count($this->lettered()) >= self::MIN_OPTIONS && $this->correctLetters() !== [];
    }

    /** Normalise picked letters to a sorted key, e.g. ['E', 'A'] => "AE". */
    public static function selectionKey(array $letters): string
    {
        $letters = array_values(array_unique(array_map('strtoupper', $letters)));
        sort($letters);

        return implode('', $letters);
    }

    /**
     * Community vote distribution keyed by answer ("A" or "AE"), sorted by count desc:
     * ['A' => ['count' => 3, 'percent' => 60], ...].
     */
    public function voteDistribution(): array
    {
        $counts = $this->votes()
            ->selectRaw('selected_option, COUNT(*) as total')
            ->groupBy('selected_option')
            ->pluck('total', 'selected_option')
            ->map(fn ($v) => (int) $v)
            ->all();

        $sum = array_sum($counts);
        arsort($counts);

        $distribution = [];
        foreach ($counts as $option => $count) {
            $distribution[$option] = [
                'count' => $count,
                'percent' => $sum ? (int) round($count * 100 / $sum) : 0,
            ];
        }

        return $distribution;
    }

    /**
     * Split a question whose text contains its options inline ("...\nA. foo\nB. bar\nC. baz")
     * into separate fields, and work out the correct letter(s) from the answer text
     * ("C. baz", or "A. foo<br>E. qux" for multiple answers).
     * Returns null when the text has no A, B, ... options in order (2-8 of them).
     */
    public static function extractEmbeddedOptions(string $question, ?string $answer): ?array
    {
        $text = str_replace(["\r\n", "\r"], "\n", $question);

        if (! preg_match_all('/^[ \t]*([A-H])[.)][ \t]+/m', $text, $marks, PREG_OFFSET_CAPTURE)) {
            return null;
        }

        $found = array_column($marks[1], 0);
        $count = count($found);
        if ($count < self::MIN_OPTIONS || $found !== array_slice(self::LETTERS, 0, $count)) {
            return null;
        }

        $stem = trim(substr($text, 0, $marks[0][0][1]));
        if ($stem === '') {
            return null;
        }

        $options = [];
        foreach ($found as $i => $letter) {
            $start = $marks[0][$i][1] + strlen($marks[0][$i][0]);
            $end = $marks[0][$i + 1][1] ?? strlen($text);
            $option = self::squish(substr($text, $start, $end - $start));
            // Text copied from dump sites often carries a "Most Voted" badge label.
            $options[] = trim(preg_replace('/\s*Most Voted$/i', '', $option));
        }

        // Answer: one letter per line/item, e.g. "A. foo" or "A. foo<br>E. qux" or "<li>C. ..</li><li>D. ..</li>".
        $answerText = preg_replace('/<\s*(br|\/p|\/li|\/div)\b[^>]*>/i', "\n", (string) $answer);
        $answerText = html_entity_decode(strip_tags($answerText), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $answerLines = array_values(array_filter(array_map([self::class, 'squish'], explode("\n", $answerText)), 'strlen'));

        $correct = [];
        $onlyRepeatsOptions = $answerLines !== [];
        foreach ($answerLines as $line) {
            if (preg_match('/^([A-H])[.)](\s|$)/', $line, $m) && in_array($m[1], $found, true)) {
                $correct[] = $m[1];
                $rest = preg_replace('/^[A-H][.)]\s*/', '', $line);
                if ($rest !== '' && ! self::sameText($rest, $options[array_search($m[1], self::LETTERS, true)])) {
                    $onlyRepeatsOptions = false;
                }

                continue;
            }

            $matched = false;
            foreach ($options as $i => $optionText) {
                if (self::sameText($line, $optionText)) {
                    $correct[] = self::LETTERS[$i];
                    $matched = true;
                }
            }
            if (! $matched) {
                $onlyRepeatsOptions = false;
            }
        }

        $correct = array_values(array_unique($correct));
        sort($correct);

        $result = [
            'question' => $stem,
            'options' => $options,
            'correct_options' => $correct ?: null,
            'is_multiple' => count($correct) > 1 || (bool) preg_match('/\(\s*choose\s+(two|three|four|\d)\s*\.?\s*\)/i', $stem),
        ];

        // If the answer only repeats the correct option(s), drop it so it isn't shown as an "explanation".
        if ($correct && $onlyRepeatsOptions) {
            $result['answer'] = null;
        }

        return $result;
    }

    private static function squish(string $value): string
    {
        // \s with /u also covers non-breaking spaces left by the editor (&nbsp;).
        return trim(preg_replace('/\s+/u', ' ', $value));
    }

    private static function sameText(string $a, string $b): bool
    {
        $normalize = fn ($s) => rtrim(mb_strtolower(trim($s)), '. ');

        return $normalize($a) !== '' && $normalize($a) === $normalize($b);
    }
}
