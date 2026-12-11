<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ServiceRequest extends Model
{
    public const STATUSES = ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled', 'declined'];
    public const OPEN_STATUSES = ['pending', 'confirmed', 'in_progress'];

    public const SERVICE_TYPES = [
        'repair' => 'Repair',
        'installation' => 'Installation',
        'maintenance' => 'Preventive Maintenance',
        'cleaning' => 'Cleaning',
    ];

    public const SERVICE_METHODS = [
        'home' => 'Home Service',
        'walk_in' => 'Walk-in',
    ];

    public const STATUS_NOTES = [
        'pending' => 'Request received. We will confirm your schedule shortly.',
        'confirmed' => 'Schedule confirmed and a technician has been assigned.',
        'in_progress' => 'Technician is on the job and working on the repair.',
        'completed' => 'Work completed and tested. Thank you for choosing APPLIFix.',
        'cancelled' => 'This request was cancelled.',
        'declined' => 'This request was declined.',
    ];

    protected $fillable = [
        'user_id', 'technician_id', 'appliance_type', 'brand_model', 'serial_number',
        'service_type', 'service_method', 'service_address', 'landmark', 'latitude', 'longitude',
        'preferred_date', 'preferred_time', 'description', 'status', 'decline_reason',
    ];

    protected function casts(): array
    {
        return ['preferred_date' => 'date'];
    }

    // ------------------------------------------------------------ Relations
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(Technician::class)->withTrashed();
    }

    public function appointment(): HasOne
    {
        return $this->hasOne(Appointment::class);
    }

    public function updates(): HasMany
    {
        return $this->hasMany(RequestUpdate::class)->orderBy('created_at')->orderBy('id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(RequestAttachment::class);
    }

    // ----------------------------------------- Accessors the Blade views use
    /** SR-2026-048 (derived from the creation year and the id). */
    protected function number(): Attribute
    {
        return Attribute::get(fn () => sprintf('SR-%s-%03d', $this->created_at->format('Y'), $this->id));
    }

    /** The views print service_type / service_method directly, so return the label. */
    protected function serviceType(): Attribute
    {
        return Attribute::get(fn (?string $value) => self::SERVICE_TYPES[$value] ?? $value);
    }

    protected function serviceMethod(): Attribute
    {
        return Attribute::get(fn (?string $value) => self::SERVICE_METHODS[$value] ?? $value);
    }

    /** service_method is exposed as a label, so check the raw value. */
    public function isHomeService(): bool
    {
        return $this->getRawOriginal('service_method') === 'home';
    }

    /** Google Maps link for the service location (GPS pin first, then the typed address). */
    protected function mapUrl(): Attribute
    {
        return Attribute::get(function () {
            if ($this->latitude !== null && $this->longitude !== null) {
                return 'https://www.google.com/maps?q='.$this->latitude.','.$this->longitude;
            }
            if ($this->service_address) {
                return 'https://www.google.com/maps/search/?api=1&query='.urlencode($this->service_address);
            }

            return null;
        });
    }

    /** @return \Illuminate\Support\Collection<int, object{status:string,note:string,at:\Carbon\Carbon}> */
    protected function timeline(): Attribute
    {
        return Attribute::get(fn () => $this->updates->map(fn (RequestUpdate $u) => (object) [
            'status' => $u->status,
            'note' => $u->note,
            'at' => $u->created_at,
        ]));
    }

    // --------------------------------------------------------------- Scopes
    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereIn('status', self::OPEN_STATUSES);
    }

    /** Free-text search used by both the customer and admin request lists. */
    public function scopeSearch(Builder $query, string $term, bool $includeCustomer = false): Builder
    {
        $term = trim($term);
        if ($term === '') {
            return $query;
        }

        $like = '%'.$term.'%';
        $typeKeys = collect(self::SERVICE_TYPES)
            ->filter(fn ($label) => str_contains(strtolower($label), strtolower($term)))
            ->keys()->all();

        return $query->where(function (Builder $w) use ($term, $like, $typeKeys, $includeCustomer) {
            $w->where('appliance_type', 'like', $like)
                ->orWhere('brand_model', 'like', $like)
                ->orWhere('serial_number', 'like', $like);

            if ($typeKeys) {
                $w->orWhereIn('service_type', $typeKeys);
            }
            // "SR-2026-048", "2026-048" or just "48" -> match by id
            if (preg_match('/^(?:SR-)?(?:\d{4}-)?(\d+)$/i', $term, $m)) {
                $w->orWhere('id', (int) $m[1]);
            }
            if ($includeCustomer) {
                $w->orWhereHas('customer', fn (Builder $c) => $c->where('name', 'like', $like));
            }
        });
    }
}
