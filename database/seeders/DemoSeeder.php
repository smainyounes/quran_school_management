<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Activity;
use App\Models\Attendance;
use App\Models\Circle;
use App\Models\Level;
use App\Models\Report;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

/** Invented people for trying the platform. Every password is "demo". */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction() || User::exists()) {
            throw new RuntimeException('The demo data only goes into an empty, non-production database.');
        }

        $this->call(DatabaseSeeder::class);
        mt_srand(20261);
        $pick = fn (array $list) => $list[mt_rand(0, count($list) - 1)];
        $password = Hash::make('demo');

        $user = fn (string $name, string $login, Role $role, string $phone, ?string $specialty = null) => User::create([
            'name' => $name, 'email' => "$login@nadi.example", 'role' => $role, 'phone' => $phone, 'specialty' => $specialty, 'password' => $password,
        ]);
        $user('المدير', 'admin', Role::Admin, '0550 00 00 00');
        $teachers = [
            $user('الأستاذ كمال مزيان', 'kamel', Role::Teacher, '0550 00 00 01', 'التجويد'),
            $user('الأستاذة نعيمة سعدي', 'naima', Role::Teacher, '0550 00 00 02', 'الحفظ والمراجعة'),
            $user('الأستاذ رشيد طالبي', 'rachid', Role::Teacher, '0550 00 00 03', 'الحفظ والمراجعة'),
            $user('الأستاذة حورية قاسمي', 'houria', Role::Teacher, '0550 00 00 04', 'التلقين للصغار'),
            $user('الأستاذ توفيق رحماني', 'toufik', Role::Teacher, '0550 00 00 05', 'القراءات'),
        ];
        $circles = collect(['حلقة التجويد', 'حلقة أبي بكر الصديق', 'حلقة عمر بن الخطاب', 'حلقة البراعم', 'حلقة الإتقان'])
            ->map(fn ($name, $i) => Circle::create(['name' => $name, 'teacher_id' => $teachers[$i]->id]));

        $names = [
            'm' => ['يوسف', 'أنس', 'عبد الرحمن', 'إسلام', 'زكريا', 'ريان', 'أيوب', 'عمر', 'إلياس', 'سيف الدين', 'ياسين', 'معاذ', 'بلال', 'هيثم', 'وسيم'],
            'f' => ['مريم', 'خديجة', 'آية', 'هبة', 'نور الهدى', 'إكرام', 'ملاك', 'رحمة', 'شيماء', 'سمية', 'رتاج', 'جنى', 'أسيل', 'بشرى', 'صفية'],
        ];
        $families = ['بن علي', 'مزيان', 'حمادي', 'بلقاسم', 'زروقي', 'سعدي', 'عيساوي', 'قاسمي', 'بوزيد', 'رحماني', 'شريف', 'منصوري', 'طالبي', 'خليفي', 'دحماني', 'بن عمر', 'لعريبي', 'مرابط', 'صالحي', 'براهيمي'];
        $levels = Level::orderBy('id')->pluck('id');
        $used = [];
        $students = collect();
        while ($students->count() < 142) {
            $i = $students->count();
            $gender = $pick(['m', 'f']);
            [$first, $last] = [$pick($names[$gender]), $pick($families)];
            if (isset($used["$first $last"])) {
                continue;
            }
            $used["$first $last"] = true;
            [$low, $high, $young, $old] = match ($i % 5) {
                3 => [1, 6, 6, 9], 4 => [30, 60, 12, 17], default => [3, 36, 10, 17]
            };
            $hizb = mt_rand($low, $high);
            $students->push(Student::create([
                'registration_number' => now()->year.(1040 + $i * 37), 'first_name' => $first, 'last_name' => $last, 'gender' => $gender,
                'birth_date' => now()->subYears(mt_rand($young, $old))->subDays(mt_rand(0, 330)), 'circle_id' => $circles[$i % 5]->id,
                'level_id' => $levels[min(4, intdiv($hizb, 12))], 'hizb' => $hizb, 'guardian_phone' => '0660 00 0'.intdiv(100 + $i, 100).' '.substr((string) (100 + $i), 1),
                'password' => $password,
            ]));
        }

        // Ten past sessions, no Fridays. Today stays open so attendance can be tried.
        $surahs = [['البقرة', 286], ['آل عمران', 200], ['النساء', 176], ['يس', 83], ['الكهف', 110], ['مريم', 98], ['الملك', 30], ['الرحمن', 78], ['الواقعة', 96], ['طه', 135]];
        $remarks = [null, null, null, 'مراجعة جيدة', 'يحتاج إلى تثبيت الحفظ', 'أداء ممتاز', 'الانتباه إلى أحكام المد'];
        $dates = collect(range(1, 14))->map(fn ($n) => today()->subDays($n))->reject->isFriday()->take(10)->reverse()->values();
        foreach ($dates as $date) {
            foreach ($circles as $c => $circle) {
                $at = $date->copy()->setTime(18, 10 + $c);
                $report = Report::create(['circle_id' => $circle->id, 'user_id' => $teachers[$c]->id, 'held_on' => $date, 'created_at' => $at, 'updated_at' => $at]);
                Attendance::insert($students->where('circle_id', $circle->id)->map(function (Student $s) use ($report, $pick, $surahs, $remarks, $at) {
                    $r = mt_rand(1, 100);
                    $status = $r <= 10 ? 'absent' : ($r <= 15 ? 'late' : 'present');
                    [$surah, $verses] = $pick($surahs);
                    $from = mt_rand(1, $verses - 15);

                    return [
                        'report_id' => $report->id, 'student_id' => $s->id, 'status' => $status, 'hizb' => $s->hizb,
                        'surah' => $status === 'absent' ? null : "$surah $from-".($from + mt_rand(5, 15)), 'remark' => $status === 'absent' ? null : $pick($remarks),
                        'created_at' => $at, 'updated_at' => $at,
                    ];
                })->values()->all());
                if ($date->equalTo($dates->last())) {
                    Activity::create(['icon' => 'calendar-check', 'text' => "تسجيل حضور {$circle->name}، {$date->format('d/m/Y')}", 'circle_id' => $circle->id, 'user_id' => $teachers[$c]->id, 'created_at' => $at]);
                }
            }
        }
    }
}
