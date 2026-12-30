<?php

namespace Tests\Feature;

use App\Models\Circle;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class StaffTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs($this->admin = User::factory()->admin()->create());
    }

    #[DataProvider('adminPages')]
    public function test_only_the_administration_opens_these_pages(string $url): void
    {
        Student::factory()->create();
        $this->get($url)->assertOk();
        $this->flushSession();
        $this->actingAs(User::factory()->create())->get($url)->assertForbidden();
    }

    public static function adminPages(): array
    {
        return array_map(fn ($u) => [$u], ['/circles', '/circles/create', '/teachers', '/teachers/create', '/users', '/users/create']);
    }

    public function test_circles_are_added_and_edited(): void
    {
        $teacher = User::factory()->create();
        $this->post('/circles', ['name' => 'حلقة النور', 'teacher_id' => $teacher->id])->assertRedirect('/circles');
        $circle = Circle::sole();
        $this->assertTrue($circle->teacher->is($teacher));
        $this->post('/circles', ['name' => 'حلقة النور'])->assertSessionHasErrors('name');
        $this->post('/circles', ['name' => 'أخرى', 'teacher_id' => $this->admin->id])->assertSessionHasErrors('teacher_id');
        $this->put("/circles/$circle->id", ['name' => 'حلقة النور', 'teacher_id' => ''])->assertSessionHasNoErrors();
        $this->assertNull($circle->fresh()->teacher_id);
    }

    public function test_a_circle_with_students_is_not_deleted(): void
    {
        $student = Student::factory()->create();
        $this->delete("/circles/$student->circle_id")->assertSessionHas('problem');
        $student->delete();
        $this->delete("/circles/$student->circle_id")->assertSessionHas('status');
        $this->assertDatabaseCount('circles', 0);
    }

    public function test_a_new_teacher_receives_a_password(): void
    {
        $this->post('/teachers', ['name' => 'الأستاذ أمين', 'email' => 'Amine@Example.com'])->assertRedirect('/teachers');
        $teacher = User::teachers()->sole();
        $this->assertSame('amine@example.com', $teacher->email);
        $this->assertTrue(Hash::check(session('credentials.password'), $teacher->password));
        $this->post('/teachers', ['name' => 'آخر', 'email' => 'AMINE@example.com'])->assertSessionHasErrors('email');
        $this->put("/teachers/{$this->admin->id}", ['name' => 'x', 'email' => 'x@example.com'])->assertNotFound();
    }

    public function test_the_last_administrator_is_protected(): void
    {
        $me = $this->admin;
        $data = ['name' => $me->name, 'email' => $me->email, 'role' => 'admin', 'active' => '1'];
        $this->put("/users/$me->id", [...$data, 'role' => 'teacher'])->assertSessionHasErrors('role');
        $this->put("/users/$me->id", [...$data, 'active' => '0'])->assertSessionHasErrors('active');
        $this->delete("/users/$me->id")->assertSessionHas('problem');
        $this->assertModelExists($me);
    }

    public function test_deleting_or_promoting_a_teacher_leaves_their_circles_without_a_teacher(): void
    {
        [$a, $b] = Circle::factory(2)->create();
        $this->delete("/users/$a->teacher_id")->assertSessionHas('status');
        $this->assertNull($a->fresh()->teacher_id);
        $this->put("/users/$b->teacher_id", ['name' => 'ب', 'email' => 'b@example.com', 'role' => 'admin', 'active' => '1'])->assertSessionHasNoErrors();
        $this->assertNull($b->fresh()->teacher_id);
    }

    public function test_a_reset_password_replaces_the_old_one(): void
    {
        $teacher = User::factory()->create();
        $this->post("/users/$teacher->id/password");
        $this->assertTrue(Hash::check(session('credentials.password'), $teacher->fresh()->password));
        $this->assertFalse(Hash::check('password', $teacher->fresh()->password));
    }
}
