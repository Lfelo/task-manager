<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;
use Carbon\CarbonInterface;

class Task extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_COMPLETED = 'completed';

    protected $fillable = [
        'title',
        'description',
        'due_date',
        'status',
        'attachment_path',
        'user_id'
    ];

    protected $casts = [
        'due_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getTimeRemainingAttribute(): string
    {
        if ($this->isCompleted()) {
            return 'Completed';
        }

        if (!$this->due_date) {
            return 'No due date';
        }

        $now = now('Asia/Kuala_Lumpur');
        $dueDate = $this->due_date->setTimezone('Asia/Kuala_Lumpur');
        
        if ($dueDate->isPast()) {
            return 'Overdue by '.$this->formatTimeDifference($dueDate, $now);
        }
        
        return 'Due in '.$this->formatTimeDifference($now, $dueDate);
    }

    protected function formatTimeDifference($start, $end): string
    {
        $diff = $start->diff($end);
        
        if ($diff->days > 0) {
            return $diff->days.' day'.($diff->days > 1 ? 's' : '');
        }
        
        if ($diff->h > 0) {
            return $diff->h.' hour'.($diff->h > 1 ? 's' : '');
        }
        
        if ($diff->i > 0) {
            return $diff->i.' minute'.($diff->i > 1 ? 's' : '');
        }
        
        return 'less than a minute';
    }

    public function getDisplayStatusAttribute(): string
    {
        return match($this->status) {
            self::STATUS_IN_PROGRESS => 'In Progress',
            self::STATUS_COMPLETED => 'Completed',
            default => 'Pending',
        };
    }

    public function getStatusClassesAttribute(): string
    {
        return match($this->status) {
            self::STATUS_COMPLETED => 'bg-green-100 text-green-800',
            self::STATUS_IN_PROGRESS => 'bg-blue-100 text-blue-800',
            default => 'bg-yellow-100 text-yellow-800',
        };
    }

    public function isOverdue(): bool
    {
        if (!$this->due_date || $this->isCompleted()) {
            return false;
        }
        
        return $this->due_date->setTimezone('Asia/Kuala_Lumpur')->isPast();
    }

    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }
}