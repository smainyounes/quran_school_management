<?php

namespace Tests\Feature;

use App\Models\ClubSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingTest extends TestCase
{
    use RefreshDatabase;

    public function test_empty_details_are_left_out(): void
    {
        $this->get('/')->assertOk()->assertSee('النادي القرآني')->assertSee('عين تادلس')->assertDontSee('noindex')
            ->assertDontSee('البريد الإلكتروني')->assertDontSee('واتساب')->assertDontSee('من هو الشيخ');
    }

    public function test_the_details_from_the_settings_are_shown(): void
    {
        ClubSetting::current()->fill(['phone' => '0550 11 22 33', 'whatsapp' => '0550 11 22 33', 'hours' => 'كل مساء', 'sheikh' => '<b>سيرته</b>'])->save();
        $this->get('/')->assertSee('tel:0550112233', false)->assertSee('https://wa.me/213550112233', false)->assertSee('كل مساء')->assertSee('&lt;b&gt;سيرته', false);
    }

    public function test_unknown_addresses_get_an_arabic_page(): void
    {
        $this->get('/nothing-here')->assertNotFound()->assertSee('لم نجد هذه الصفحة');
    }
}
