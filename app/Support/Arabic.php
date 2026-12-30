<?php

namespace App\Support;

use Carbon\CarbonInterface;

/** Arabic counting and dates. */
class Arabic
{
    private const DAYS = ['الأحد', 'الاثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة', 'السبت'];

    /** For searching: people type احمد for أحمد, and فاطمه for فاطمة. */
    public static function plain(string $text): string
    {
        $text = preg_replace('/[\x{064B}-\x{0652}\x{0640}]/u', '', $text);

        return mb_strtolower(trim(strtr($text, ['أ' => 'ا', 'إ' => 'ا', 'آ' => 'ا', 'ٱ' => 'ا', 'ى' => 'ي', 'ة' => 'ه'])));
    }

    /** A noun agrees with its number: one, two, 3 to 10, 11 and more. */
    public static function count(int $n, string $one, string $two, string $few, string $many): string
    {
        $rest = $n % 100;

        return match (true) {
            $n === 1 => $one,
            $n === 2 => $two,
            $n === 0, $rest >= 3 && $rest <= 10 => "$n $few",
            $rest >= 11 => "$n $many",
            default => $n.' '.explode(' ', $one)[0],
        };
    }

    public static function hizbs(int $n): string
    {
        return self::count($n, 'حزب واحد', 'حزبان', 'أحزاب', 'حزباً');
    }

    public static function students(int $n): string
    {
        return self::count($n, 'طالب واحد', 'طالبان', 'طلاب', 'طالباً');
    }

    public static function absences(int $n): string
    {
        return $n === 0 ? 'لا يوجد' : self::count($n, 'غياب واحد', 'غيابان', 'غيابات', 'غياباً');
    }

    public static function times(int $n): string
    {
        return $n === 0 ? 'لا يوجد' : self::count($n, 'مرة واحدة', 'مرتان', 'مرات', 'مرة');
    }

    public static function sessions(int $n): string
    {
        return self::count($n, 'حصة واحدة', 'حصتين', 'حصص', 'حصة');
    }

    public static function day(CarbonInterface $date): string
    {
        return self::DAYS[$date->dayOfWeek];
    }
}
