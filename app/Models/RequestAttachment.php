<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RequestAttachment extends Model
{
    protected $fillable = ['service_request_id', 'name', 'path', 'mime_type', 'size_bytes'];

    public function serviceRequest(): BelongsTo
    {
        return $this->belongsTo(ServiceRequest::class);
    }

    protected function size(): Attribute
    {
        return Attribute::get(function () {
            $bytes = (int) $this->size_bytes;

            if ($bytes >= 1048576) {
                return round($bytes / 1048576, 1).' MB';
            }
            if ($bytes >= 1024) {
                return round($bytes / 1024).' KB';
            }

            return $bytes.' B';
        });
    }
}