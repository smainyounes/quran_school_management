<?php

namespace App\Models;

use App\Enums\Role;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

/** A staff account: administration or teacher. Students sign in with their own model. */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;

    protected $fillable = ['name', 'email', 'phone', 'specialty', 'role', 'active', 'password', 'activities_seen_at'];

    protected $hidden = ['password', 'remember_token'];

    protected $attributes = ['active' => true];

    protected function casts(): array
    {
        return [
            'role' => Role::class,
            'active' => 'boolean',
            'password' => 'hashed',
            'activities_seen_at' => 'datetime',
            'deletion_requested_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::deleted(fn (self $user) => Activity::forget($user->getOriginal('name')));
        static::updated(fn (self $user) => $user->wasChanged('name') && Activity::forget($user->getOriginal('name')));
    }

    protected function email(): Attribute
    {
        return Attribute::set(fn (string $value) => mb_strtolower(trim($value)));
    }

    public function circles(): HasMany
    {
        return $this->hasMany(Circle::class, 'teacher_id');
    }

    public function scopeTeachers(Builder $query): void
    {
        $query->where('role', Role::Teacher);
    }

    public function isAdmin(): bool
    {
        return $this->role === Role::Admin;
    }

    public function isLastAdmin(): bool
    {
        return $this->isAdmin() && $this->active
            && ! static::where('role', Role::Admin)->where('active', true)->whereKeyNot($this->id)->exists();
    }

    /** The name without its title, for tight places. */
    public function shortName(): string
    {
        return preg_replace('/^الأستاذة? /u', '', $this->name);
    }
}
