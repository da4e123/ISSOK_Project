<?php

namespace App\Models;

use App\Enums\UserRole;
use App\Enums\WorkLogStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkLog extends Model
{
    //
    use HasFactory;
    protected $casts = [
        'status' => WorkLogStatus::class,
    ];

    protected $fillable = [
        'user_id',
        'project_id',
        'date',
        'hours',
        'description',
        'status',
        'approved_by',
        'approved_at',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function canEdit() : bool {
        return $this->status == WorkLogStatus::PENDING;
    }

    public function submit() : void {
        $this->update(['status' => WorkLogStatus::PENDING]);
    }

    public function approve($userId) : void {
        abort_unless(auth()->user()->role === UserRole::MANAGER, 403);

        $this->update([
            'status' => WorkLogStatus::APPROVED,
            'approved_by' => $userId,
        ]);
    }

    public function reject() : void {
        $this->update(['status' => WorkLogStatus::REJECTED]);
    }
}
