<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Circle;
use App\Models\ClubSetting;
use App\Models\Level;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrivacyTest extends TestCase
{
    use RefreshDatabase;

    public function test_everyone_can_read_the_policy_in_both_languages(): void
    {
        ClubSetting::current()->fill(['email' => 'club@example.com'])->save();
        foreach (['/privacy' => 'سياسة الخصوصية', '/privacy/en' => 'Privacy policy'] as $url => $title) {
            $this->get($url)->assertOk()->assertSee($title)->assertSee('id="delete"', false)->assertSee('club@example.com')->assertDontSee('noindex');
        }
        $this->get('/privacy/fr')->assertNotFound();
    }

    public function test_it_is_linked_from_the_public_page_the_sign_in_page_and_the_panel(): void
    {
        $link = 'href="'.route('privacy').'"';
        $this->get('/')->assertSee($link, false);
        $this->get('/login')->assertSee($link, false);
        $this->actingAs(Student::factory()->create(), 'student')->get('/me')->assertSee($link, false);
    }

    public function test_a_deleted_or_renamed_person_disappears_from_the_notifications(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $details = ['gender' => 'm', 'birth_date' => '2014-05-02', 'circle_id' => Circle::factory()->create()->id, 'level_id' => Level::create(['name' => 'م'])->id, 'hizb' => 3];
        foreach (['20260001' => 'أحمد', '20260002' => 'بلال'] as $number => $name) {
            $this->post('/students', [...$details, 'registration_number' => (string) $number, 'first_name' => $name, 'last_name' => 'سعدي'])->assertSessionHasNoErrors();
        }
        $this->post('/teachers', ['name' => 'الأستاذ أمين', 'email' => 'amine@example.com']);
        $this->assertDatabaseCount('activities', 3);

        $this->delete('/students/'.Student::firstWhere('first_name', 'أحمد')->id);
        $this->delete('/users/'.User::firstWhere('email', 'amine@example.com')->id);
        $this->assertSame(['إضافة طالب جديد: بلال سعدي'], Activity::pluck('text')->all());

        Student::firstWhere('first_name', 'بلال')->update(['first_name' => 'جمال']);
        $this->assertDatabaseCount('activities', 0);
    }

    public function test_notifications_are_deleted_after_thirty_days(): void
    {
        $this->travel(-31)->days();
        Activity::record('user', 'قديم');
        $this->travelBack();
        Activity::record('user', 'جديد');
        $this->assertSame(['جديد'], Activity::pluck('text')->all());
    }
}
