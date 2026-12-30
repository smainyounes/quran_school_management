<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;

/** The menu of the person signed in, and the help topic of the open page. */
class Navigation
{
    private const ITEMS = [
        ['route' => 'dashboard', 'label' => 'اليوم', 'icon' => 'house', 'for' => ['admin', 'teacher'], 'main' => true],
        ['route' => 'me', 'label' => 'حفظي', 'icon' => 'house', 'for' => ['student'], 'main' => true],
        ['route' => 'attendance', 'label' => 'الحضور', 'icon' => 'calendar-check', 'for' => ['admin', 'teacher'], 'main' => true],
        ['route' => 'students.index', 'label' => 'الطلاب', 'icon' => 'student', 'for' => ['admin', 'teacher'], 'main' => true],
        ['route' => 'circles.index', 'label' => 'الحلقات', 'icon' => 'circle-dashed', 'for' => ['admin'], 'main' => true],
        ['route' => 'teachers.index', 'label' => 'المعلمون', 'icon' => 'chalkboard-teacher', 'for' => ['admin'], 'main' => true],
        ['route' => 'reports', 'label' => 'التقارير', 'icon' => 'chart-bar', 'for' => ['admin', 'teacher'], 'main' => true],
        ['route' => 'settings.edit', 'label' => 'إعدادات النادي', 'icon' => 'gear', 'for' => ['admin'], 'main' => false],
        ['route' => 'users.index', 'label' => 'الحسابات', 'icon' => 'user-gear', 'for' => ['admin'], 'main' => false],
        ['route' => 'help', 'label' => 'دليل الاستعمال', 'icon' => 'question', 'for' => ['admin', 'teacher'], 'main' => false],
        ['route' => 'help', 'label' => 'دليل الاستعمال', 'icon' => 'question', 'for' => ['student'], 'main' => true],
    ];

    public static function role(): string
    {
        return auth('student')->check() ? 'student' : auth('web')->user()->role->value;
    }

    public static function main(): array
    {
        return self::items(true);
    }

    public static function extra(): array
    {
        return self::items(false);
    }

    private static function items(bool $main): array
    {
        return array_values(array_filter(self::ITEMS, fn ($i) => $i['main'] === $main && in_array(self::role(), $i['for']) && Route::has($i['route'])));
    }

    public static function isActive(array $item): bool
    {
        return self::section($item['route']) === self::section((string) Route::currentRouteName());
    }

    /** Opens the guide at the topic of the current page. */
    public static function helpUrl(): string
    {
        $topic = ['teachers' => 'circles', 'users' => 'settings'][self::section((string) Route::currentRouteName())] ?? self::section((string) Route::currentRouteName());

        return route('help', in_array($topic, ['help', 'password', 'levels'], true) ? [] : [$topic]);
    }

    private static function section(string $route): string
    {
        return explode('.', $route)[0];
    }
}
