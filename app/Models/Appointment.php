<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    public const STATUS_SCHEDULED = 'scheduled';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    /** Ratings at or below this need a written explanation. */
    public const LOW_RATING = 3;

    public const UPCOMING_STATUSES = [self::STATUS_SCHEDULED, self::STATUS_CONFIRMED];

    protected $fillable = [
        'service_request_id', 'technician_id', 'start_at', 'end_at', 'status', 'rating', 'rating_comment', 'rated_at',
    ];

    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'rated_at' => 'datetime',
            'rating' => 'integer',
        ];
    }

    /** Named `request` because the views read $appointment->request->... */
    public function request(): BelongsTo
    {
        return $this->belongsTo(ServiceRequest::class, 'service_request_id');
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(Technician::class)->withTrashed();
    }

    protected function start(): Attribute
    {
        return Attribute::get(fn () => $this->start_at);
    }

    protected function end(): Attribute
    {
        return Attribute::get(fn () => $this->end_at);
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->whereIn('status', self::UPCOMING_STATUSES);
    }
}
