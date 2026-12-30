<?php

namespace Tests\Feature;

use App\Models\Circle;
use App\Models\Level;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StudentTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    private function details(array $changes = []): array
    {
        return [
            'registration_number' => '20260001', 'first_name' => 'أحمد', 'last_name' => 'بن علي', 'gender' => 'm', 'birth_date' => '2014-05-02',
            'circle_id' => Circle::factory()->create()->id, 'level_id' => Level::create(['name' => 'م'])->id, 'hizb' => 3, 'guardian_phone' => '', ...$changes,
        ];
    }

    public function test_the_administration_adds_a_student_who_can_then_sign_in(): void
    {
        $this->actingAs($this->admin())->post('/students', $this->details())->assertRedirect('/students')->assertSessionHas('status');
        $password = session('credentials.password');
        $this->get('/students')->assertSee('أحمد بن علي')->assertSee($password);
        $this->get('/students')->assertDontSee($password);
        $this->assertTrue(Hash::check($password, Student::sole()->password));

        $this->post('/logout');
        $this->post('/login', ['as' => 'student', 'login' => '20260001', 'password' => $password])->assertRedirect('/home');
        $this->assertAuthenticated('student');
    }

    public function test_wrong_details_are_explained_in_arabic(): void
    {
        $taken = Student::factory()->create();
        $wrong = $this->details(['registration_number' => $taken->registration_number, 'hizb' => 61, 'birth_date' => now()->addYear()->format('Y-m-d'), 'first_name' => '']);
        $this->actingAs($this->admin())->postJson('/students', $wrong)->assertUnprocessable()->assertJsonValidationErrors([
            'registration_number' => 'هذه القيمة مستعملة من قبل.', 'hizb' => 'أدخل عدداً بين 0 و60.', 'birth_date' => 'التاريخ غير صحيح.', 'first_name' => 'هذا الحقل مطلوب.',
        ]);
    }

    public function test_search_ignores_hamzas_and_word_order(): void
    {
        Student::factory()->create(['first_name' => 'أحمد', 'last_name' => 'بن علي']);
        Student::factory()->create(['first_name' => 'فاطمة', 'last_name' => 'زروقي']);
        $this->actingAs($this->admin());
        $this->get('/students?q='.urlencode('علي احمد'))->assertSee('أحمد بن علي')->assertDontSee('فاطمة');
        $this->get('/students?q='.urlencode('فاطمه'))->assertSee('فاطمة زروقي')->assertDontSee('أحمد');
        $this->get('/students?q=%25')->assertSee('لا نتائج مطابقة');
    }

    public function test_a_teacher_sees_only_their_students_and_changes_none(): void
    {
        $teacher = User::factory()->create();
        $mine = Student::factory()->for(Circle::factory()->for($teacher, 'teacher'))->create(['first_name' => 'Mine']);
        $other = Student::factory()->create(['first_name' => 'Other']);
        $this->actingAs($teacher);
        $this->get('/students')->assertSee('Mine')->assertDontSee('Other');
        $this->get("/students/$mine->id")->assertOk()->assertDontSee('كلمة مرور جديدة');
        $this->get("/students/$other->id")->assertNotFound();
        $this->get('/students/create')->assertForbidden();
        $this->put("/students/$mine->id", [])->assertForbidden();
        $this->delete("/students/$mine->id")->assertForbidden();
        $this->post("/students/$mine->id/password")->assertForbidden();
    }

    public function test_editing_resetting_and_deleting(): void
    {
        $student = Student::factory()->create();
        $this->actingAs($this->admin());
        $this->get("/students/$student->id/edit", ['X-Drawer' => '1'])->assertOk()->assertSee($student->registration_number)->assertDontSee('<html', false);
        $this->put("/students/$student->id", $this->details(['hizb' => 9]))->assertRedirect('/students');
        $this->assertSame(9, $student->fresh()->hizb);

        $this->post("/students/$student->id/password");
        $this->assertTrue(Hash::check(session('credentials.password'), $student->fresh()->password));

        $this->delete("/students/$student->id")->assertRedirect('/students');
        $this->assertModelMissing($student);
    }
}
