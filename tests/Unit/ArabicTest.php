<?php

namespace Tests\Unit;

use App\Support\Arabic;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

class ArabicTest extends TestCase
{
    #[TestWith([0, '0 أحزاب'])]
    #[TestWith([1, 'حزب واحد'])]
    #[TestWith([2, 'حزبان'])]
    #[TestWith([3, '3 أحزاب'])]
    #[TestWith([10, '10 أحزاب'])]
    #[TestWith([11, '11 حزباً'])]
    #[TestWith([60, '60 حزباً'])]
    #[TestWith([100, '100 حزب'])]
    #[TestWith([103, '103 أحزاب'])]
    public function test_the_noun_agrees_with_the_number(int $n, string $expected): void
    {
        $this->assertSame($expected, Arabic::hizbs($n));
    }
}
