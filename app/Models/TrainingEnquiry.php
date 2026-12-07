<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingEnquiry extends Model
{
    public const STATUSES = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'closed' => 'Closed',
    ];

    protected $fillable = [
        'training_id',
        'name',
        'email',
        'phone',
        'preferred_mode',
        'message',
        'status',
    ];

    public function training(): BelongsTo
    {
        return $this->belongsTo(Training::class)->withTrashed();
    }
}
