<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Attendance;
use App\Models\Circle;
use App\Models\Level;
use App\Models\Report;
use App\Models\Student;
use App\Models\User;
use App\Support\TemporaryPassword;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * A test teacher and a test student for the reviewers of Google Play, with invented data.
 * Safe on the live site: everything sits in a test circle that the administration's pages leave out.
 *
 * Running it again refreshes the sessions and keeps the passwords. TEST_PASSWORD=... sets them both.
 */
class TestAccountsSeeder extends Seeder
{
    public const TEACHER = 'test.teacher@nadi.example';

    /** Real registration numbers start with a year, so these are always free. */
    public const STUDENT = '10000001';

    public function run(): void
    {
        $password = env('TEST_PASSWORD');
        $shown = [];

        DB::transaction(function () use ($password, &$shown) {
            $teacher = User::firstOrNew(['email' => self::TEACHER]);
            $shown[] = ['Teacher', self::TEACHER, $this->setPassword($teacher, $password)];
            $teacher->fill(['name' => 'الأستاذ التجريبي', 'role' => Role::Teacher, 'active' => true, 'specialty' => 'حساب للتجربة'])->save();
            $teacher->forceFill(['deletion_requested_at' => null])->save();

            $circle = Circle::firstOrNew(['is_test' => true]);
            $circle->forceFill(['name' => 'حلقة تجريبية', 'teacher_id' => $teacher->id, 'is_test' => true])->save();
            $level = Level::orderBy('id')->first() ?? Level::create(['name' => 'المستوى 1']);

            $names = [['سامي', 'التجريبي', 'm', 12], ['ليلى', 'مثال', 'f', 24], ['كريم', 'مثال', 'm', 5], ['هدى', 'مثال', 'f', 41], ['نبيل', 'مثال', 'm', 8], ['سلمى', 'مثال', 'f', 17], ['عادل', 'مثال', 'm', 30], ['رانية', 'مثال', 'f', 2]];
            $students = [];
            foreach ($names as $i => [$first, $last, $gender, $hizb]) {
                $number = (string) ((int) self::STUDENT + $i);
                $student = Student::firstOrNew(['registration_number' => $number]);
                $new = $this->setPassword($student, $i === 0 ? $password : null);
                if ($i === 0) {
                    $shown[] = ['Student', $number, $new];
                }
                $student->fill(['first_name' => $first, 'last_name' => $last, 'gender' => $gender, 'birth_date' => today()->subYears(10 + $i % 5), 'circle_id' => $circle->id, 'level_id' => $level->id, 'hizb' => $hizb]);
                $student->forceFill(['deletion_requested_at' => null])->save();
                $students[] = $student;
            }

            $this->sessions($circle, $teacher, $students);
        });

        $this->command?->table(['Account', 'Signs in with', 'Password'], $shown);
    }

    /** Returns what to show: the password when it is new, never an existing one. */
    private function setPassword(User|Student $person, ?string $chosen): string
    {
        if ($person->exists && ! $chosen) {
            return '(unchanged)';
        }

        return $person->password = $chosen ?: TemporaryPassword::make();
    }

    /** Eight past sessions. Today stays open, so that recording attendance can be tried. */
    private function sessions(Circle $circle, User $teacher, array $students): void
    {
        $circle->reports()->delete();
        $surahs = ['البقرة 1-20', 'يس 1-12', 'الملك 1-15', 'مريم 1-15', 'الكهف 1-10'];
        $remarks = ['أداء ممتاز', null, 'مراجعة جيدة', null, 'يحتاج إلى تثبيت'];
        $dates = collect(range(1, 12))->map(fn ($n) => today()->subDays($n))->reject->isFriday()->take(8)->values();

        foreach ($dates as $d => $date) {
            $report = Report::create(['circle_id' => $circle->id, 'user_id' => $teacher->id, 'held_on' => $date]);
            foreach ($students as $s => $student) {
                $mark = ($d * 5 + $s * 3) % 11;
                $absent = $mark === 1 || ($s === 4 && $d < 3);
                Attendance::create([
                    'report_id' => $report->id, 'student_id' => $student->id,
                    'status' => $absent ? 'absent' : ($mark === 2 ? 'late' : 'present'),
                    'hizb' => max(0, $student->hizb - intdiv($d, 4)),
                    'surah' => $absent ? null : $surahs[($d + $s) % 5], 'remark' => $absent ? null : $remarks[($d + $s) % 5],
                ]);
            }
        }
    }
}
