<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Conversation extends Model
{
    protected $fillable = [
        'user_id',
        'subject',
        'status',
        'last_message_at'
    ];

    protected $casts = [
        'last_message_at' => 'datetime',
        'status' => 'string',
    ];

    /**
     * Get the user that owns the conversation.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all messages in this conversation.
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->orderBy('created_at', 'asc');
    }

    /**
     * Get the latest message in this conversation.
     */
    public function latestMessage()
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    /**
     * Check if conversation is active
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Get unread messages count for admin
     */
    public function unreadMessagesForAdmin(): int
    {
        return $this->messages()
            ->where('sender_type', 'user')
            ->whereNull('read_at')
            ->count();
    }

    /**
     * Get unread messages count for user
     */
    public function unreadMessagesForUser(): int
    {
        return $this->messages()
            ->where('sender_type', 'admin')
            ->whereNull('read_at')
            ->count();
    }

    /**
     * Mark messages as read for admin
     */
    public function markAsReadForAdmin(): void
    {
        $this->messages()
            ->where('sender_type', 'user')
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    /**
     * Mark messages as read for user
     */
    public function markAsReadForUser(): void
    {
        $this->messages()
            ->where('sender_type', 'admin')
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }
}
