<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatMessage extends Model
{
    protected $fillable = ['customer_id', 'sender_id', 'body', 'read_at'];

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /** Messages a customer has not read yet (sent by support staff). */
    public static function unreadForCustomer(int $customerId): int
    {
        return static::where('customer_id', $customerId)
            ->where('sender_id', '!=', $customerId)
            ->whereNull('read_at')
            ->count();
    }

    /** Customer messages that no staff member has opened yet. */
    public static function unreadForStaff(): int
    {
        return static::whereColumn('sender_id', 'customer_id')
            ->whereNull('read_at')
            ->count();
    }

    /** Shape sent to the chat widget. `mine` is relative to who is looking. */
    public function toChat(int $viewerId): array
    {
        return [
            'id' => $this->id,
            'body' => $this->body,
            'mine' => $this->sender_id === $viewerId,
            'at' => $this->created_at->format('g:i A'),
            'day' => $this->created_at->format('M j, Y'),
        ];
    }
}
