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
