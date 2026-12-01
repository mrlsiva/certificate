<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamQuestion extends Model
{
    use HasFactory;

    public const OPTION_KEYS = ['A', 'B', 'C', 'D'];

    protected $fillable = [
        'exam_id',
        'question',
        'topic',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'correct_option',
        'answer',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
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

    /**
     * Non-empty options keyed by letter, e.g. ['A' => '...', 'B' => '...'].
     */
    public function options(): array
    {
        $options = [];

        foreach (self::OPTION_KEYS as $key) {
            $value = $this->{'option_'.strtolower($key)};
            if (filled($value)) {
                $options[$key] = $value;
            }
        }

        return $options;
    }

    /**
     * Split a question whose text contains its options inline ("...\nA. foo\nB. bar\nC. baz\nD. qux")
     * into separate fields, and work out the correct letter from the answer text ("C. baz" or "baz").
     * Returns null when the text does not contain exactly options A-D in order.
     */
    public static function extractEmbeddedOptions(string $question, ?string $answer): ?array
    {
        $text = str_replace(["\r\n", "\r"], "\n", $question);

        // Match any lettered line so 5+ option questions (A-E, "Choose two") are rejected rather than mangled.
        if (! preg_match_all('/^[ \t]*([A-H])[.)][ \t]+/m', $text, $marks, PREG_OFFSET_CAPTURE)
            || array_column($marks[1], 0) !== self::OPTION_KEYS) {
            return null;
        }

        $result = ['question' => trim(substr($text, 0, $marks[0][0][1]))];
        if ($result['question'] === '') {
            return null;
        }

        foreach (self::OPTION_KEYS as $i => $letter) {
            $start = $marks[0][$i][1] + strlen($marks[0][$i][0]);
            $end = $marks[0][$i + 1][1] ?? strlen($text);
            $option = self::squish(substr($text, $start, $end - $start));
            // Text copied from dump sites often carries a "Most Voted" badge label.
            $result['option_'.strtolower($letter)] = trim(preg_replace('/\s*Most Voted$/i', '', $option));
        }

        $plainAnswer = self::squish(html_entity_decode(strip_tags((string) $answer), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $result['correct_option'] = null;

        if (preg_match('/^([A-D])[.)](\s|$)/', $plainAnswer, $m)) {
            $result['correct_option'] = $m[1];
        } else {
            foreach (self::OPTION_KEYS as $letter) {
                if (self::sameText($plainAnswer, $result['option_'.strtolower($letter)])) {
                    $result['correct_option'] = $letter;
                }
            }
        }

        // If the answer only repeats the correct option, drop it so it isn't shown as an "explanation".
        if ($result['correct_option']) {
            $correctText = $result['option_'.strtolower($result['correct_option'])];
            $answerWithoutLetter = preg_replace('/^[A-D][.)]\s*/', '', $plainAnswer);
            if (self::sameText($answerWithoutLetter, $correctText)) {
                $result['answer'] = null;
            }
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

    public function hasOptions(): bool
    {
        return count($this->options()) >= 2 && filled($this->correct_option);
    }

    /**
     * Community vote distribution: ['A' => ['count' => 3, 'percent' => 60], ...] sorted by count desc.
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
}
