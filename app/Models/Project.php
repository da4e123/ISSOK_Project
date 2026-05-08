<?php

namespace App\Models;

use App\Enums\ProjectStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'name',
        'status',
        'description',
        'start_date',
        'end_date',
        'approved_by',
        'approved_at',
    ];
    protected $casts = [
        'status' => ProjectStatus::class,
    ];
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    public function workLogs() : HasMany {
        return $this->hasMany(WorkLog::class);
    }
}
