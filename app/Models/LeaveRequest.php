<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveRequest extends Model
{
    protected $table = 'leave_requests';

    protected $fillable = [
        'user_id',
        'leave_type',
        'start_date',
        'end_date',
        'reason',
        'attachment',
        'status',
        'tu_approved_by',
        'tu_approved_at',
        'tu_note',
        'principal_approved_by',
        'principal_approved_at',
        'principal_note',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'tu_approved_at' => 'datetime',
            'principal_approved_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tuApprover(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tu_approved_by');
    }

    public function principalApprover(): BelongsTo
    {
        return $this->belongsTo(User::class, 'principal_approved_by');
    }
}
