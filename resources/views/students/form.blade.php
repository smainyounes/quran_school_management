<x-panel :title="$student->exists ? 'تعديل بيانات الطالب' : 'إضافة طالب جديد'">
    <form method="post" action="{{ $student->exists ? route('students.update', $student) : route('students.store') }}" class="grid grid-cols-2 gap-3" novalidate>@csrf @if ($student->exists) @method('put') @endif
        <x-field box="col-span-2" name="registration_number" label="رقم التسجيل (8 أرقام)" :value="$student->registration_number" maxlength="8" inputmode="numeric" />
        <x-field name="last_name" label="اللقب" :value="$student->last_name" />
        <x-field name="first_name" label="الاسم" :value="$student->first_name" />
        <x-field name="gender" type="select" label="الجنس" :value="$student->gender" :options="['m' => 'ذكر', 'f' => 'أنثى']" />
        <x-field name="birth_date" type="date" label="تاريخ الميلاد" :value="$student->birth_date?->format('Y-m-d')" />
        <x-field name="circle_id" type="select" label="الحلقة" :value="$student->circle_id" :options="$circles" />
        <x-field name="level_id" type="select" label="المستوى" :value="$student->level_id" :options="$levels" />
        <x-field name="hizb" type="number" label="الأحزاب المحفوظة" :value="$student->hizb" min="0" max="60" />
        <x-field name="guardian_phone" type="tel" label="هاتف الولي" :value="$student->guardian_phone" optional ltr />
        <x-form-end :submit="$student->exists ? 'تحديث' : 'إضافة'" /></form>
</x-panel>
