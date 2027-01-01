<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** What happened lately, shown behind the bell. */
class Activity extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['icon', 'text', 'circle_id', 'user_id', 'created_at'];

    /** The privacy policy states this period. */
    private const KEPT_DAYS = 30;

    public static function record(string $icon, string $text, ?int $circleId = null): void
    {
        static::create(['icon' => $icon, 'text' => $text, 'circle_id' => $circleId, 'user_id' => auth('web')->id()]);
        static::where('created_at', '<', now()->subDays(self::KEPT_DAYS))->delete();
    }

    /** A deleted person's name must not live on in the notifications. */
    public static function forget(string $name): void
    {
        static::whereLike('text', '%: '.addcslashes($name, '%_\\'))->delete();
    }

    public function scopeVisibleTo(Builder $query, User $user): void
    {
        $user->isAdmin()
            ? $query->where(fn (Builder $q) => $q->whereNull('circle_id')->orWhereIn('circle_id', Circle::visibleTo($user)->select('id')))
            : $query->whereIn('circle_id', $user->circles()->select('id'));
    }

    /** New to this person: later than their last look, and not their own doing. */
    public function scopeUnseenBy(Builder $query, User $user): void
    {
        $query->visibleTo($user)
            ->where(fn (Builder $q) => $q->whereNull('user_id')->orWhere('user_id', '!=', $user->id))
            ->when($user->activities_seen_at, fn (Builder $q, $seen) => $q->where('created_at', '>', $seen));
    }
}
