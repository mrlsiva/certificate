<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Exam extends Model
{
    /** @use HasFactory<\Database\Factories\ExamFactory> */
    use HasFactory, SoftDeletes, HasSlug;

    protected $slugSourceField = 'title';

    protected $fillable = [
        'certificate_id',
        'title',
        'slug',
        'short_description',
        'description',
        'actual_price',
        'discount_type',
        'discount_value',
        'discounted_price',
        'offer_label',
        'terms_conditions',
        'status',
        'sort_order',
        'seo_title',
        'seo_description',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'sort_order' => 'integer',
            'actual_price' => 'decimal:2',
            'discount_value' => 'decimal:2',
            'discounted_price' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Exam $exam) {
            $exam->discounted_price = $exam->calculateDiscountedPrice();
        });
    }

    public function calculateDiscountedPrice(): float
    {
        $actual = (float) $this->actual_price;
        $value = (float) $this->discount_value;

        return match ($this->discount_type) {
            'flat' => max($actual - $value, 0),
            'percentage' => max($actual - ($actual * $value / 100), 0),
            default => $actual,
        };
    }

    public function savingsAmount(): float
    {
        return max((float) $this->actual_price - (float) $this->discounted_price, 0);
    }

    public function savingsPercent(): int
    {
        $actual = (float) $this->actual_price;

        return $actual > 0 ? (int) round($this->savingsAmount() * 100 / $actual) : 0;
    }

    public function certificate(): BelongsTo
    {
        return $this->belongsTo(Certificate::class);
    }

    public function sections(): HasMany
    {
        return $this->hasMany(ExamSection::class)->orderByRaw('sort_order = 0')->orderBy('sort_order');
    }

    public function questions(): HasMany
    {
        // id as tie-breaker keeps question numbers stable for SEO URLs and listings.
        return $this->hasMany(ExamQuestion::class)->orderByRaw('sort_order = 0')->orderBy('sort_order')->orderBy('id');
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderByRaw('sort_order = 0')->orderBy('sort_order')->orderByDesc('id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
