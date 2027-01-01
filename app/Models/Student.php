<?php

namespace App\Models;

use App\Casts\DateOnly;
use App\Support\Arabic;
use Database\Factories\StudentFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Student extends Authenticatable
{
    /** @use HasFactory<StudentFactory> */
    use HasFactory;

    public const MAX_HIZB = 60;

    protected $fillable = [
        'registration_number', 'first_name', 'last_name', 'gender', 'birth_date',
        'circle_id', 'level_id', 'hizb', 'guardian_phone', 'password',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected static function booted(): void
    {
        static::deleted(self::forgetName(...));
        static::updated(fn (self $student) => $student->wasChanged('first_name', 'last_name') && self::forgetName($student));
        static::saving(fn (self $student) => $student->search = Arabic::plain($student->fullName().' '.$student->registration_number));
    }

    protected static function forgetName(self $student): void
    {
        Activity::forget($student->getOriginal('first_name').' '.$student->getOriginal('last_name'));
    }

    protected function casts(): array
    {
        return ['birth_date' => DateOnly::class, 'deletion_requested_at' => 'datetime', 'hizb' => 'integer', 'password' => 'hashed'];
    }

    public function circle(): BelongsTo
    {
        return $this->belongsTo(Circle::class);
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    /** Administration sees every student, a teacher only those of their circles. */
    public function scopeVisibleTo(Builder $query, User $user): void
    {
        $query->whereHas('circle', fn (Builder $circle) => $circle->visibleTo($user));
    }

    /** Every word must appear, in any order. */
    public function scopeSearch(Builder $query, ?string $text): void
    {
        foreach (preg_split('/\s+/', Arabic::plain((string) $text), -1, PREG_SPLIT_NO_EMPTY) as $word) {
            $query->whereLike('search', '%'.addcslashes($word, '%_\\').'%');
        }
    }

    public function fullName(): string
    {
        return "$this->first_name $this->last_name";
    }

    /** A free eight-digit number starting with the current year. */
    public static function nextRegistrationNumber(): string
    {
        do {
            $number = now()->year.random_int(1000, 9999);
        } while (static::where('registration_number', $number)->exists());

        return $number;
    }

    /** The last sessions, oldest first. */
    public function recentAttendances(int $limit)
    {
        return $this->attendances()->with('report')
            ->join('reports', 'reports.id', '=', 'attendances.report_id')
            ->select('attendances.*')->orderByDesc('reports.held_on')->limit($limit)->get()->reverse()->values();
    }

    /** @return array{total:int, present:int, late:int, absent:int, rate:?int} */
    public function attendanceSummary(): array
    {
        $counts = $this->attendances()->toBase()->selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status');
        $total = (int) $counts->sum();
        $absent = (int) ($counts['absent'] ?? 0);

        return [
            'total' => $total,
            'present' => (int) ($counts['present'] ?? 0),
            'late' => (int) ($counts['late'] ?? 0),
            'absent' => $absent,
            'rate' => $total ? (int) round(($total - $absent) / $total * 100) : null,
        ];
    }
}
