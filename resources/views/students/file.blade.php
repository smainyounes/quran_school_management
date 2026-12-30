@php use App\Support\Arabic; @endphp
<div class="bg-deep text-white p-6 sm:p-8">
    <div class="flex justify-between items-start gap-4"><div><p class="text-mint"><bdi>{{ $student->registration_number }}</bdi></p><h2 class="text-3xl font-bold">{{ $student->fullName() }}</h2><p class="text-mint">{{ $student->circle->name }}، {{ $student->circle->teacherName() }}</p></div>
        @if (request()->header('X-Drawer'))<button type="button" class="round bg-white text-ink" data-close aria-label="إغلاق"><x-icon name="x" /></button>@endif</div>
    <p class="mt-6 mb-3 text-lg"><b>{{ Arabic::hizbs($student->hizb) }}</b> من 60</p><x-stars :hizb="$student->hizb" />
</div>
<div class="p-6 sm:p-8">
    <dl class="grid grid-cols-2 gap-x-6 gap-y-4 [&_dt]:text-sm [&_dt]:text-mute [&_dd]:font-semibold">
        <div><dt>نسبة الحضور</dt><dd>{{ $summary['rate'] === null ? 'لا حصص بعد' : $summary['rate'].'%' }}</dd></div>
        <div><dt>الغياب</dt><dd>{{ Arabic::absences($summary['absent']) }}</dd></div>
        <div><dt>المستوى</dt><dd>{{ $student->level->name }}</dd></div>
        <div><dt>تاريخ الميلاد</dt><dd><bdi>{{ $student->birth_date->format('d/m/Y') }}</bdi></dd></div>
        <div><dt>هاتف الولي</dt><dd>@if ($student->guardian_phone)<a href="tel:{{ preg_replace('/[^\d+]/', '', $student->guardian_phone) }}" dir="ltr" class="underline decoration-saf underline-offset-4">{{ $student->guardian_phone }}</a>@else غير مسجل @endif</dd></div>
        <div><dt>آخر الحصص</dt><dd>@if ($recent->isEmpty()) لا يوجد @else<x-past :statuses="$recent->pluck('status')" />@endif</dd></div>
    </dl>
    @if (auth()->user()->isAdmin())
        <div class="flex flex-wrap items-center gap-x-6 gap-y-3 mt-8"><x-act icon="pencil-simple" :href="route('students.edit', $student)" data-drawer>تعديل البيانات</x-act>
            <x-new-password :action="route('students.password', $student)" :name="$student->fullName()" />
            <x-delete :action="route('students.destroy', $student)" confirm="سيُحذف {{ $student->fullName() }} مع سجل حضوره نهائياً." /></div>
    @endif
</div>
