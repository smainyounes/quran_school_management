@php
    use App\Support\Arabic;
    $shade = fn ($r) => match (true) { $r >= 97 => '#0a5a45', $r >= 92 => '#0d6e54', $r >= 86 => '#4b9a80', $r >= 78 => '#a9d3bf', default => '#f0c3cc' };
    $edge = 'bg-white sticky -start-5 sm:-start-7 -ms-5 sm:-ms-7 z-10';
    $day = $date->format('Y-m-d');
@endphp
<x-layout.app title="التقارير">
    <x-page-head title="سجل الحصص">نسبة الحضور في كل حصة. اختر خانة لقراءة تقريرها.
        @if ($older || $page > 1)<x-slot:actions>
            @if ($older)<a class="quiet" href="{{ route('reports', ['page' => $page + 1]) }}"><x-icon name="arrow-right" />حصص أقدم</a>@endif
            @if ($page > 1)<a class="quiet" href="{{ route('reports', $page > 2 ? ['page' => $page - 1] : []) }}">حصص أحدث<x-icon name="arrow-left" /></a>@endif
        </x-slot:actions> @endif
    </x-page-head>
    <section class="sheetbox mb-6 overflow-x-auto" id="matrix">
        <div class="grid gap-1.5 min-w-[40rem] sm:min-w-[46rem] [--c1:6.5rem] sm:[--c1:11rem]" style="grid-template-columns:var(--c1) repeat({{ $dates->count() }},minmax(0,1fr))"><span class="{{ $edge }}"></span>
            @foreach ($dates as $d)<span class="text-center text-xs text-mute font-semibold leading-tight">{{ Arabic::day($d) }}<b class="kufi block text-base text-ink">{{ $d->format('j/n') }}</b></span>@endforeach
            @foreach ($circles as $c)
                <b class="self-stretch flex items-center leading-tight ps-5 sm:ps-7 pe-2 text-sm sm:text-base {{ $edge }}">{{ $c->name }}</b>
                @foreach ($dates as $d)
                    @php $cell = $cells->get($c->id.'|'.$d->format('Y-m-d')); $rate = $cell?->total ? (int) round($cell->came / $cell->total * 100) : null; $on = $c->is($circle) && $d->equalTo($date); @endphp
                    @if ($rate !== null)
                        <a href="{{ route('reports', array_filter(['circle' => $c->id, 'date' => $d->format('Y-m-d'), 'page' => $page > 1 ? $page : null])) }}" @if ($on) aria-current="true" data-center @endif aria-label="{{ $c->name }}، {{ $d->format('d/m/Y') }}، {{ $rate }}%" @class(['h-14 rounded-2xl kufi font-bold grid place-items-center', $rate >= 92 ? 'text-white' : 'text-ink']) style="background:{{ $shade($rate) }};{{ $on ? 'box-shadow:0 0 0 3px #fff,0 0 0 6px #f4ad1f' : '' }}">{{ $rate }}%</a>
                    @else
                        <span class="h-14 rounded-2xl grid place-items-center text-mute" style="box-shadow:inset 0 0 0 2px #dbe6d9">—</span>
                    @endif
                @endforeach
            @endforeach
        </div>
    </section>
    <section class="grid lg:grid-cols-[22rem_1fr] gap-6 items-start">
        <aside class="bg-deep text-white rounded-[2.5rem] p-6 lg:sticky lg:top-6"><h2 class="text-2xl font-bold">{{ $circle->name }}</h2><p class="text-mint mb-4">{{ $circle->teacherName() }}، {{ Arabic::day($date) }} <bdi>{{ $date->format('d/m/Y') }}</bdi></p>
            @if ($report)
                <div class="max-w-[14rem] mx-auto"><x-ring :students="$report->attendances->pluck('student')->sortBy('id')->values()" :statuses="$report->statuses()" dark link><b class="kufi text-4xl font-bold leading-none">{{ $report->came }}</b><span class="text-mint text-sm">من {{ $report->total }}</span></x-ring></div>
                <div class="flex flex-wrap gap-x-5 gap-y-1 mt-6"><x-act icon="printer" class="bg-white! text-ink!" :href="route('reports.print', ['date' => $day, 'circle' => $circle->id])" target="_blank">طباعة التقرير</x-act>
                    @if ($circles->count() > 1)<a class="quiet text-mint!" target="_blank" href="{{ route('reports.print', ['date' => $day]) }}">طباعة كل حلقات اليوم</a>@endif
                    <a class="quiet text-mint!" href="{{ route('attendance', ['circle' => $circle->id, 'date' => $day]) }}">تعديل التقرير</a></div>
            @endif
        </aside>
        <div class="bg-white rounded-[2rem] p-2 sm:p-3">
            @forelse ($lines as $line)
                <a class="row grid-cols-[1fr_auto] md:grid-cols-[13rem_5rem_5rem_1fr]" href="{{ route('students.show', $line->student_id) }}" data-drawer><b class="text-lg leading-snug">{{ $line->student->fullName() }}</b><x-mark :status="$line->status" /><span class="kufi text-mute">حزب {{ $line->hizb }}</span><span class="text-sm">@if ($line->surah)<b>{{ $line->surah }}</b>@endif @if ($line->remark)<span class="text-mute block">{{ $line->remark }}</span>@endif</span></a>
            @empty
                <x-nothing>لا تقرير لهذه الحلقة في هذا اليوم</x-nothing>
            @endforelse
        </div>
    </section>
</x-layout.app>
