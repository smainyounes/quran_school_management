<?php

namespace App\Models;

use Database\Factories\CircleFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Circle extends Model
{
    /** @use HasFactory<CircleFactory> */
    use HasFactory;

    protected $fillable = ['name', 'teacher_id'];

    protected function casts(): array
    {
        return ['is_test' => 'boolean'];
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /** Always in the same order, so each student keeps the same seat in the ring. */
    public function students(): HasMany
    {
        return $this->hasMany(Student::class)->orderBy('id');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function latestReport(): HasOne
    {
        return $this->hasOne(Report::class)->ofMany('held_on', 'max');
    }

    /** The administration does not see the circle of the test accounts (TestAccountsSeeder). */
    public function scopeVisibleTo(Builder $query, User $user): void
    {
        $user->isAdmin() ? $query->where('is_test', false) : $query->where('teacher_id', $user->id);
    }

    public function teacherName(): string
    {
        return $this->teacher?->name ?? 'بدون معلم';
    }
}
