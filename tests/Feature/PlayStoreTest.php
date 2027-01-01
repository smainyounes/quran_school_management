<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Circle;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\TestAccountsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PlayStoreTest extends TestCase
{
    use RefreshDatabase;

    private function as($person, string $guard = 'web'): static
    {
        $this->flushSession();
        foreach (['web', 'student'] as $g) {
            auth($g)->forgetUser();
        }

        return $this->actingAs($person, $guard);
    }

    public function test_a_student_asks_for_deletion_and_the_administration_carries_it_out(): void
    {
        $student = Student::factory()->create(['first_name' => 'Asking']);
        $admin = User::factory()->admin()->create();
        $this->as($student, 'student')->get('/me')->assertSee(route('account.deletion'));
        $this->get('/account/deletion')->assertOk()->assertSee('اطلب حذف حسابي');
        $this->post('/account/deletion', ['password' => 'wrong'])->assertSessionHasErrors('password');
        $this->assertNull($student->fresh()->deletion_requested_at);
        $this->post('/account/deletion', ['password' => 'password'])->assertSessionHas('status');
        $this->post('/account/deletion', ['password' => 'password']);
        $this->assertSame(1, Activity::count());
        $this->assertNull(Activity::sole()->user_id);
        $this->get('/account/deletion')->assertSee('إلغاء الطلب');

        $this->as($student->circle->teacher)->get('/dashboard')->assertDontSee('طلبات حذف الحساب');
        $this->as($admin)->get('/dashboard')->assertSee('طلبات حذف الحساب')->assertSee('يوجد جديد');
        $this->delete("/students/$student->id");
        $this->assertModelMissing($student);
        $this->assertSame(0, Activity::count());
        $this->get('/dashboard')->assertDontSee('طلبات حذف الحساب');
    }

    public function test_a_request_can_be_cancelled_or_dismissed(): void
    {
        $teacher = User::factory()->create();
        $ask = fn () => $this->as($teacher->fresh())->post('/account/deletion', ['password' => 'password']);
        $ask();
        $this->delete('/account/deletion');
        $this->assertNull($teacher->fresh()->deletion_requested_at);

        $ask();
        $this->delete("/deletion-requests/user/$teacher->id")->assertForbidden();
        $this->as(User::factory()->admin()->create())->delete("/deletion-requests/user/$teacher->id")->assertSessionHas('status');
        $this->assertNull($teacher->fresh()->deletion_requested_at);
    }

    public function test_the_only_administrator_cannot_ask(): void
    {
        $this->as(User::factory()->admin()->create())->post('/account/deletion', ['password' => 'password'])->assertSessionHasErrors('password');
    }

    public function test_the_test_accounts_work_and_stay_out_of_the_clubs_pages(): void
    {
        $this->app->detectEnvironment(fn () => 'production');
        $this->artisan('db:seed', ['--class' => TestAccountsSeeder::class, '--force' => true])->assertSuccessful();
        $this->app->detectEnvironment(fn () => 'testing');
        $teacher = User::firstWhere('email', TestAccountsSeeder::TEACHER);
        $student = Student::firstWhere('registration_number', TestAccountsSeeder::STUDENT);

        $this->as($teacher)->get('/dashboard')->assertOk()->assertSee('حلقة تجريبية')->assertSee('تسجيل حضور اليوم');
        $this->get('/reports')->assertOk()->assertSee('سامي التجريبي');
        $this->as($student, 'student')->get('/me')->assertOk()->assertSee('12 حزباً');

        $real = Student::factory()->create(['first_name' => 'Real']);
        $this->as($teacher)->get('/students')->assertDontSee('Real');
        $this->get("/students/$real->id")->assertNotFound();

        $this->as(User::factory()->admin()->create());
        foreach (['/dashboard', '/students', '/circles', '/attendance', '/reports', '/students/create', '/activities'] as $url) {
            $this->get($url)->assertOk()->assertDontSee('حلقة تجريبية')->assertDontSee('سامي التجريبي');
        }

        // Again: fresh sessions, same people, same passwords
        $old = [$teacher->password, $student->password];
        $this->seed(TestAccountsSeeder::class);
        $this->assertSame($old, [$teacher->fresh()->password, $student->fresh()->password]);
        $this->assertSame([1, 9, 8], [Circle::where('is_test', true)->count(), Student::count(), Circle::firstWhere('is_test', true)->reports()->count()]);

        putenv('TEST_PASSWORD=chosen-one');
        $this->seed(TestAccountsSeeder::class);
        putenv('TEST_PASSWORD');
        $this->assertTrue(Hash::check('chosen-one', $student->fresh()->password));

        $this->artisan('club:remove-test-accounts')->assertSuccessful();
        $this->assertSame(['Real'], Student::pluck('first_name')->all());
        $this->assertModelMissing($teacher);
    }

    public function test_android_finds_the_link_to_the_app(): void
    {
        $this->getJson('/.well-known/assetlinks.json')->assertOk()->assertExactJson([]);
        config(['services.android' => ['package' => 'dz.example.club', 'fingerprints' => 'aa:bb, CC:DD']]);
        $this->getJson('/.well-known/assetlinks.json')->assertJsonPath('0.target.package_name', 'dz.example.club')
            ->assertJsonPath('0.target.sha256_cert_fingerprints', ['AA:BB', 'CC:DD'])->assertCookieMissing(config('session.cookie'));
    }
}
