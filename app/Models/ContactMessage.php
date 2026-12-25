<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Schema;

class ContactMessage extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'status',
        'is_read',
        'is_replied',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'is_replied' => 'boolean',
        ];
    }

    /**
     * Mark inquiry as read
     */
    public function markAsRead(): bool
    {
        return $this->update([
            'status' => 'read',
            'is_read' => true,
        ]);
    }

    /**
     * Mark inquiry as replied
     */
    public function markAsReplied(): bool
    {
        return $this->update([
            'status' => 'replied',
            'is_read' => true,
            'is_replied' => true,
        ]);
    }

    /**
     * Mark inquiry as new / unread
     */
    public function markAsNew(): bool
    {
        return $this->update([
            'status' => 'new',
            'is_read' => false,
            'is_replied' => false,
        ]);
    }

    /**
     * Scope query by status
     */
    public function scopeWithStatus($query, ?string $status)
    {
        if (empty($status) || $status === 'all') {
            return $query;
        }

        return $query->where('status', $status);
    }

    /**
     * Get count of unread/new messages - with schema detection
     * Handles both old (is_read only) and new (status column) database schemas
     * 
     * @return int Count of unread messages
     */
    public static function getUnreadCount(): int
    {
        try {
            // Check if status column exists in contact_messages table
            $hasStatusColumn = Schema::hasColumn('contact_messages', 'status');

            if ($hasStatusColumn) {
                // New schema: use status column with fallback to is_read
                return static::query()
                    ->where(function ($q) {
                        $q->where('status', 'new')
                            ->orWhere(function ($subQ) {
                                $subQ->whereNull('status')
                                    ->where('is_read', false);
                            });
                    })
                    ->count();
            } else {
                // Old schema: use is_read column only
                return static::query()
                    ->where('is_read', false)
                    ->count();
            }
        } catch (\Throwable $e) {
            // If anything goes wrong, fail gracefully with a safe fallback
            try {
                // Try the old schema fallback first
                return static::query()
                    ->where('is_read', false)
                    ->count();
            } catch (\Throwable $e2) {
                // If even that fails, return 0 to prevent breaking the UI
                return 0;
            }
        }
    }
}
