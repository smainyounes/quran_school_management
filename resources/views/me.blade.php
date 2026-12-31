@php use App\Enums\AttendanceStatus; use App\Models\Student; use App\Support\Arabic; $left = Student::MAX_HIZB - $student->hizb; @endphp
<x-layout.app title="حفظي">
    <x-install-button class="bg-white rounded-full px-5 mb-6" />
    <section class="bg-deep text-white rounded-[2.5rem] p-6 sm:p-10 mb-6 grid lg:grid-cols-[1fr_34rem] gap-8 items-center">
        <div><p class="text-mint text-lg">السلام عليكم، {{ $student->first_name }}</p><h1 class="font-sans! font-bold! text-4xl sm:text-6xl leading-tight! mt-2">{{ $student->hizb ? 'حفظت' : 'بداية' }} <span class="text-saf">{{ $student->hizb ? Arabic::hizbs($student->hizb) : 'موفقة' }}</span></h1>
            <p class="text-lg mt-3">{{ $left ? 'هدفك القادم: الحزب '.($student->hizb + 1).'. بقي '.Arabic::hizbs($left).' لختم القرآن الكريم.' : 'ختمت القرآن الكريم، بارك الله فيك.' }}</p>
            <p class="text-mint mt-6">{{ $student->circle->name }}، {{ $student->circle->teacherName() }}، {{ $student->level->name }}</p></div>
        <x-stars :hizb="$student->hizb" next />
    </section>
    <section class="grid lg:grid-cols-[7fr_5fr] gap-6 items-start">
        <div class="sheetbox"><h2 class="text-2xl font-bold mb-3">آخر حصصي</h2>
            @if ($recent->isEmpty())<x-nothing>لا حصص مسجلة بعد</x-nothing>@endif
            <ol>@foreach ($recent as $line)
                <li class="row grid-cols-[4.5rem_1fr_auto] px-0!"><span class="text-sm text-mute leading-tight">{{ Arabic::day($line->report->held_on) }}<b class="kufi block text-base text-ink">{{ $line->report->held_on->format('j/n') }}</b></span><span><b>{{ $line->surah ?: ($line->status === AttendanceStatus::Absent ? 'لم تُسمِّع' : 'دون سورة مسجلة') }}</b>@if ($line->remark)<span class="block text-sm text-mute">{{ $line->remark }}</span>@endif</span><x-mark :status="$line->status" /></li>
            @endforeach</ol></div>
        <div class="sheetbox"><h2 class="text-2xl font-bold">مواظبتي</h2>
            @if ($summary['rate'] === null)<x-nothing>تظهر هنا بعد أول حصة</x-nothing>@else
                <p class="kufi font-bold text-6xl text-zel mt-3">{{ $summary['rate'] }}%</p><p class="text-mute">نسبة الحضور في {{ Arabic::sessions($summary['total']) }}</p>
                <div class="h-2.5 rounded-full bg-leaf mt-4"><div class="h-full rounded-full bg-zel" style="width:{{ $summary['rate'] }}%"></div></div>
                <dl class="grid grid-cols-2 gap-4 mt-6"><div><dt class="text-mute text-sm">الغياب</dt><dd class="font-bold text-lg">{{ Arabic::absences($summary['absent']) }}</dd></div><div><dt class="text-mute text-sm">التأخر</dt><dd class="font-bold text-lg">{{ Arabic::times($summary['late']) }}</dd></div></dl>
            @endif</div>
    </section>
</x-layout.app>
