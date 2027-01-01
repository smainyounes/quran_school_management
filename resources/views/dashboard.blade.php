@php
    use App\Enums\AttendanceStatus;
    use App\Support\Arabic;
    $absent = $counts['absent'] ?? 0;
    $top = max(1, ...$spread);
@endphp
<x-layout.app title="اليوم">
    <x-install-button class="bg-white rounded-full px-5 mb-6" />
    @if ($deletions->isNotEmpty())
        <section class="sheetbox mb-8"><h2 class="text-2xl font-bold">طلبات حذف الحساب</h2><p class="text-mute mb-2">وعدت سياسة الخصوصية بتنفيذها خلال 30 يوماً. تأكد من هوية صاحب الطلب أولاً.</p>
            @foreach ($deletions as $person)
                @php $isStudent = $person instanceof App\Models\Student; $name = $isStudent ? $person->fullName() : $person->name; @endphp
                <div class="row md:grid-cols-[1fr_auto]"><div class="flex items-center gap-4"><x-arch :name="$name" /><span><b class="block text-lg leading-snug">{{ $name }}</b><span class="text-sm text-mute">{{ $isStudent ? 'طالب' : $person->role->label() }}، <bdi>{{ $person->deletion_requested_at->format('d/m/Y') }}</bdi></span></span></div>
                    <div class="flex flex-wrap gap-x-5 max-md:ps-15"><x-delete :action="route($isStudent ? 'students.destroy' : 'users.destroy', $person)" :confirm="'سيُحذف حساب '.$name.' وبياناته نهائياً.'" label="حذف نهائي" /><form method="post" action="{{ route('deletions.dismiss', [$isStudent ? 'student' : 'user', $person->id]) }}">@csrf @method('delete')<button class="quiet">إبقاء الحساب</button></form></div></div>
            @endforeach</section>
    @endif
    <section class="flex flex-wrap items-end justify-between gap-6 mb-8">
        <div>
            @if ($last)
                <p class="text-mute text-lg">{{ $last->isToday() ? 'حصة اليوم' : 'آخر حصة' }}، {{ Arabic::day($last) }} <bdi>{{ $last->format('d/m/Y') }}</bdi></p>
                <h1 class="font-sans! font-bold! text-4xl sm:text-6xl leading-[1.25]!">حضر <span class="text-zel">{{ $counts->sum() - $absent }}</span> من {{ $counts->sum() }}</h1>
                <p class="flex flex-wrap gap-x-6 gap-y-1 mt-3">@foreach (['present' => 'في الوقت', 'late' => 'متأخرون', 'absent' => 'غائبون'] as $key => $label)<span class="flex items-center gap-2"><x-past :statuses="[AttendanceStatus::from($key)]" /><b>{{ $counts[$key] ?? 0 }}</b> {{ $label }}</span>@endforeach</p>
            @else
                <h1 class="font-sans! font-bold! text-4xl">لم تُسجَّل أي حصة بعد</h1>
            @endif
        </div>
        <div class="max-w-sm">
            @if ($waiting->isNotEmpty())
                <p class="mb-3 text-lg">{{ $waiting->count() === $circles->count() ? 'لم يُسجَّل حضور اليوم بعد.' : 'بقي اليوم: '.$waiting->pluck('name')->implode('، ').'.' }}</p>
                <x-act icon="arrow-left" :href="route('attendance', ['circle' => $waiting[0]->id])">تسجيل حضور اليوم</x-act>
            @elseif ($last?->isToday())
                <p class="text-lg font-semibold text-zel">اكتمل تسجيل حضور اليوم.</p>
            @endif
        </div>
    </section>
    <section class="arrive bg-deep text-white rounded-[2.5rem] p-6 sm:p-10 mb-6 flex lg:justify-around gap-8 overflow-x-auto snap-x" aria-label="الحلقات">
        @forelse ($circles as $circle)
            @php
                $marks = $circle->students->map(fn ($s) => $statuses[$s->id] ?? null)->filter();
                $came = $marks->reject(fn ($s) => $s === AttendanceStatus::Absent)->count();
            @endphp
            <a href="{{ $last ? route('reports', ['circle' => $circle->id, 'date' => $last->format('Y-m-d')]) : route('attendance', ['circle' => $circle->id]) }}" class="snap-center flex-none w-44 lg:w-auto lg:flex-1 lg:max-w-[14rem] text-center group">
                <x-ring :students="$circle->students" :statuses="$statuses" dark>@if ($marks->isNotEmpty())<b class="kufi text-3xl xl:text-4xl font-bold leading-none">{{ $came }}</b><span class="text-mint text-sm">من {{ $marks->count() }}</span>@else<span class="text-mint text-sm">لا تقرير</span>@endif</x-ring>
                <span class="block font-bold text-lg mt-4 group-hover:text-saf">{{ $circle->name }}</span><span class="text-mint text-sm">{{ $circle->teacher?->shortName() ?? 'بدون معلم' }}</span></a>
        @empty
            <p class="py-10 text-center text-mint text-lg flex-1">{{ auth()->user()->isAdmin() ? 'لا توجد حلقات بعد. أضف المعلمين ثم الحلقات ثم الطلاب.' : 'لم تُسند إليك حلقة بعد. تواصل مع الإدارة.' }}</p>
        @endforelse
    </section>
    <section class="grid lg:grid-cols-[7fr_5fr] gap-6 items-start">
        <div class="sheetbox"><h2 class="text-2xl font-bold">يحتاجون إلى متابعة</h2><p class="text-mute mb-3">غيابان أو أكثر في آخر عشر حصص</p>
            @forelse ($care as $row)
                <a class="row grid-cols-[auto_1fr_auto] sm:grid-cols-[auto_1fr_auto_5rem]" href="{{ route('students.show', $row->student) }}" data-drawer><x-arch :name="$row->student->first_name" /><span><b class="block">{{ $row->student->fullName() }}</b><span class="text-sm text-mute">{{ $row->student->circle->name }}</span></span><span class="hidden sm:block"><x-past :statuses="$row->statuses" /></span><span class="text-pom font-semibold text-sm text-end">{{ Arabic::absences($row->absences) }}</span></a>
            @empty
                <x-nothing>{{ $last ? 'لا أحد. المواظبة ممتازة.' : 'تظهر هنا الغيابات المتكررة' }}</x-nothing>
            @endforelse
        </div>
        <div class="sheetbox"><h2 class="text-2xl font-bold">أين وصل الحفظ؟</h2><p class="text-mute">عدد الطلاب حسب الأحزاب المحفوظة</p>
            <div class="grid grid-cols-6 gap-2 sm:gap-3 items-end h-52 mt-5">@foreach ($spread as $i => $n)<div class="h-full flex flex-col justify-end items-center"><b class="kufi text-lg">{{ $n }}</b><span class="w-full bg-zel" style="height:{{ round($n / $top * 72, 1) }}%;min-height:4px;border-radius:99px 99px 6px 6px;opacity:{{ .45 + $i * .11 }}"></span></div>@endforeach</div>
            <div class="grid grid-cols-6 gap-2 sm:gap-3 text-center text-xs text-mute mt-2">@foreach ($spread as $i => $n)<span>{{ $i * 10 + 1 }} إلى {{ $i * 10 + 10 }}</span>@endforeach</div></div>
    </section>
</x-layout.app>
