<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Training extends Model
{
    use HasSlug, SoftDeletes;

    public const MODES = [
        'online' => 'Online (Live)',
        'classroom' => 'Classroom',
        'hybrid' => 'Online + Classroom',
    ];

    protected $slugSourceField = 'title';

    protected $fillable = [
        'title',
        'slug',
        'category',
        'image',
        'short_description',
        'description',
        'syllabus',
        'highlights',
        'duration',
        'mode',
        'level',
        'price',
        'offer_price',
        'next_batch_date',
        'is_featured',
        'status',
        'sort_order',
        'seo_title',
        'seo_description',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
            'price' => 'decimal:2',
            'offer_price' => 'decimal:2',
            'next_batch_date' => 'date',
        ];
    }

    public function enquiries(): HasMany
    {
        return $this->hasMany(TrainingEnquiry::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderByDesc('is_featured')->orderByRaw('sort_order = 0')->orderBy('sort_order')->orderByDesc('id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function modeLabel(): string
    {
        return self::MODES[$this->mode] ?? ucfirst((string) $this->mode);
    }

    /** The price a learner pays: the offer price when one is set and lower, else the regular price. */
    public function currentPrice(): ?float
    {
        $price = $this->price !== null ? (float) $this->price : null;
        $offer = $this->offer_price !== null ? (float) $this->offer_price : null;

        if ($offer !== null && ($price === null || $offer < $price)) {
            return $offer;
        }

        return $price;
    }

    public function savingsPercent(): int
    {
        $price = (float) $this->price;
        $current = $this->currentPrice();

        if ($price <= 0 || $current === null || $current >= $price) {
            return 0;
        }

        return (int) round(($price - $current) / $price * 100);
    }

    /** @return array<int, string> */
    public function highlightList(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $this->highlights))));
    }

    public function imageUrl(): ?string
    {
        return $this->image ? asset('storage/'.$this->image) : null;
    }
}
