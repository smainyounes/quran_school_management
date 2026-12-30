<?php

namespace App\Models;

use App\Casts\DateOnly;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** The attendance report of one circle on one day. */
class Report extends Model
{
    protected $fillable = ['circle_id', 'user_id', 'held_on'];

    protected function casts(): array
    {
        return ['held_on' => DateOnly::class];
    }

    public function circle(): BelongsTo
    {
        return $this->belongsTo(Circle::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    /** Student id => status, for colouring the ring. */
    public function statuses(): array
    {
        return $this->attendances->pluck('status', 'student_id')->all();
    }

    public function scopeVisibleTo(Builder $query, User $user): void
    {
        if (! $user->isAdmin()) {
            $query->whereRelation('circle', 'teacher_id', $user->id);
        }
    }
}
