<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TelegramNotificationPreference extends Model
{
    protected $fillable = [
        'user_id',
        'attendance_success',
        'late_attendance',
        'absence_reminder',
        'leave_updates',
        'system_updates',
    ];

    protected function casts(): array
    {
        return [
            'attendance_success' => 'boolean',
            'late_attendance' => 'boolean',
            'absence_reminder' => 'boolean',
            'leave_updates' => 'boolean',
            'system_updates' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}