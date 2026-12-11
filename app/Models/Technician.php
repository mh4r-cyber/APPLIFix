<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Technician extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'phone', 'email', 'specialization', 'is_verified'];

    protected function casts(): array
    {
        return ['is_verified' => 'boolean'];
    }

    public function serviceRequests(): HasMany
    {
        return $this->hasMany(ServiceRequest::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function scopeVerified(Builder $query): Builder
    {
        return $query->where('is_verified', true);
    }

    /** Adds `active_jobs_count` so the views can show workload without N+1 queries. */
    public function scopeWithActiveJobs(Builder $query): Builder
    {
        return $query->withCount([
            'serviceRequests as active_jobs_count' => fn ($q) => $q->whereIn('status', ServiceRequest::OPEN_STATUSES),
        ]);
    }

    /** $t->active_jobs in the views. */
    protected function activeJobs(): Attribute
    {
        return Attribute::get(fn () => $this->attributes['active_jobs_count']
            ?? $this->serviceRequests()->whereIn('status', ServiceRequest::OPEN_STATUSES)->count());
    }
}
