<?php

namespace App\Support;

use Illuminate\Contracts\Auth\Authenticatable;

/** A password the administration hands over in person. Shown once, stored only as a hash. */
class TemporaryPassword
{
    // Without look-alikes such as l, 1, o and 0
    private const LETTERS = 'abcdefghjkmnpqrstuvwxyz23456789';

    public static function make(): string
    {
        return implode('', array_map(fn () => self::LETTERS[random_int(0, strlen(self::LETTERS) - 1)], range(1, 8)));
    }

    /** Replaces a forgotten password; the old one, and any session using it, stops working. */
    public static function reset(Authenticatable $person): string
    {
        $password = self::make();
        $person->forceFill(['password' => $password, 'remember_token' => null])->save();

        return $password;
    }

    /** What the next page shows to the administrator. */
    public static function handover(string $name, string $login, string $password): array
    {
        return ['credentials' => compact('name', 'login', 'password')];
    }
}
