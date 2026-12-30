<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Once;

/** The club's own details: a single row. */
class ClubSetting extends Model
{
    protected $fillable = [
        'name', 'parent', 'town', 'school_year', 'phone', 'whatsapp', 'email', 'address', 'hours', 'facebook', 'sheikh',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Once::flush());
    }

    public static function current(): self
    {
        return once(fn () => static::first() ?? new static(self::defaults()));
    }

    /** @return array<string, string> */
    public static function defaults(): array
    {
        $start = now()->month >= 9 ? now()->year : now()->year - 1;

        return [
            'name' => 'النادي القرآني الشيخ قبورة محمد رحمه الله',
            'parent' => 'تابع لجمعية العلماء المسلمين الجزائريين',
            'town' => 'عين تادلس',
            'school_year' => $start.'/'.($start + 1),
        ];
    }

    /** Digits only, as wa.me expects. A local 0X number becomes +213. */
    public function whatsappNumber(): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $this->whatsapp);

        return $digits === '' ? null : preg_replace('/^(00213|0)/', '213', $digits);
    }
}
