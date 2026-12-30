@php
    use App\Enums\AttendanceStatus;
    use App\Support\Arabic;
    $admin = auth()->user()->isAdmin();
    $day = $date->format('Y-m-d');
    $version = (string) $report?->updated_at?->timestamp;
    $lines = $circle->students->mapWithKeys(function ($s) use ($saved) {
        $line = $saved->get($s->id);

        return [$s->id => [
            'status' => old("lines.$s->id.status", $line?->status->value),
            'hizb' => old("lines.$s->id.hizb", $line?->hizb ?? $s->hizb),
            'surah' => old("lines.$s->id.surah", $line?->surah),
            'remark' => old("lines.$s->id.remark", $line?->remark),
        ]];
    });
    $statuses = $lines->map(fn ($l) => AttendanceStatus::tryFrom((string) $l['status']))->filter()->all();
    $here = collect($statuses)->reject(fn ($s) => $s === AttendanceStatus::Absent)->count();
@endphp
<x-layout.app title="الحضور">
    <x-page-head title="الحضور">@if ($report)<span class="text-zel font-semibold">هذا التقرير محفوظ، ويمكنك تعديله.</span>@else حدّد الجميع حاضرين، ثم عدّل من غاب أو تأخر @endif
        <span id="att-restored" class="block text-ink font-semibold" hidden>استُعيد ما سجّلته سابقاً ولم تحفظه.</span></x-page-head>
    <datalist id="surahs">@foreach (App\Support\Surahs::NAMES as $name)<option value="{{ $name }}">@endforeach</datalist>
    <div class="flex flex-wrap items-center gap-x-8 gap-y-3 mb-6">
        @if ($circles->count() > 1)<nav class="pick" aria-label="الحلقة">@foreach ($circles as $c)<a href="{{ route('attendance', ['circle' => $c->id, 'date' => $day]) }}" @if ($c->is($circle)) aria-current="true" @endif>{{ $c->name }}</a>@endforeach</nav>@endif
        <div class="flex items-center gap-1 max-w-full overflow-x-auto py-1">
            @foreach ($week as $d)
                @php $on = $d->equalTo($date); @endphp
                <a href="{{ route('attendance', ['circle' => $circle->id, 'date' => $d->format('Y-m-d')]) }}" @if ($on) aria-current="date" data-center @endif @class(['flex-none w-14 rounded-t-full rounded-b-2xl pt-3 pb-2 text-center', $on ? 'bg-ink text-white' : 'hover:bg-leaf'])><span class="block text-[.68rem] font-semibold">{{ $d->isToday() ? 'اليوم' : Arabic::day($d) }}</span><b class="kufi text-xl leading-tight">{{ $d->day }}</b><span class="block h-2 leading-[0]">@if (in_array($d->format('Y-m-d'), $reported))<span class="stardot text-xs" title="محفوظ"></span>@endif</span></a>
            @endforeach
            <form action="{{ route('attendance') }}" class="on-paper ms-2"><input type="hidden" name="circle" value="{{ $circle->id }}"><label class="well py-1!"><span>تاريخ آخر</span><input type="date" name="date" max="{{ today()->format('Y-m-d') }}" value="{{ $day }}" data-submit></label></form>
        </div>
    </div>
    <form method="post" action="{{ route('attendance') }}" id="attendance" class="grid lg:grid-cols-[22rem_1fr] gap-6 items-start" autocomplete="off"
        data-draft="att:{{ auth()->id() }}:{{ $circle->id }}:{{ $day }}" data-version="{{ $version }}" @if (session()->hasOldInput()) data-resubmit @endif data-done="{{ $admin ? 'حفظ التقرير' : 'إرسال التقرير إلى الإدارة' }}">@csrf
        <input type="hidden" name="circle" value="{{ $circle->id }}"><input type="hidden" name="date" value="{{ $day }}"><input type="hidden" name="version" value="{{ $version }}">
        <aside class="bg-deep text-white rounded-[2.5rem] p-6 lg:sticky lg:top-6">
            <div class="max-w-[13rem] lg:max-w-none mx-auto"><x-ring :students="$circle->students" :statuses="$statuses" dark><b class="kufi text-5xl font-bold leading-none" id="att-here">{{ $here }}</b><span class="text-mint">من {{ $circle->students->count() }}</span></x-ring></div>
            <div class="flex justify-center mt-4"><x-act type="button" icon="checks" class="bg-white! text-ink!" data-all-present>الكل حاضر</x-act></div>
        </aside>
        <div>
            <div class="bg-white rounded-[2rem] p-2 sm:p-3">
                @foreach ($circle->students as $student)
                    @php $line = $lines[$student->id]; $name = "lines[$student->id]"; $optional = $report && ! $saved->has($student->id); @endphp
                    <div class="rounded-3xl" data-line="{{ $student->id }}" @if ($optional) data-optional @endif>
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 px-3 py-2.5"><b class="flex-1 min-w-[9rem] text-lg">{{ $student->fullName() }}</b>
                            <div class="say" role="radiogroup" aria-label="حضور {{ $student->fullName() }}">@foreach (AttendanceStatus::cases() as $status)<label class="{{ $status->value }}"><input type="radio" name="{{ $name }}[status]" value="{{ $status->value }}" @checked($line['status'] === $status->value)><x-icon :name="$status->icon()" />{{ $status->label() }}</label>@endforeach</div>
                            <button type="button" class="round" data-open aria-expanded="false" aria-label="الحفظ والملاحظة، {{ $student->fullName() }}"><span data-filled @if (! $line['surah'] && ! $line['remark']) hidden @endif><x-icon name="pencil-simple" /></span><span data-blank @if ($line['surah'] || $line['remark']) hidden @endif><x-icon name="caret-down" /></span></button></div>
                        <div data-details hidden><div class="on-paper grid sm:grid-cols-[auto_1fr_1fr] gap-3 px-3 pb-4">
                            <div class="flex items-center gap-1 bg-white rounded-2xl px-2 py-1.5"><button type="button" class="round" data-step="-1" aria-label="إنقاص الحزب"><x-icon name="minus" /></button><label class="text-center w-16"><span class="block text-xs text-mute font-semibold">الحزب</span><input class="kufi font-bold text-xl leading-none w-full text-center bg-transparent outline-none" inputmode="numeric" name="{{ $name }}[hizb]" value="{{ $line['hizb'] }}"></label><button type="button" class="round" data-step="1" aria-label="زيادة الحزب"><x-icon name="plus" /></button></div>
                            <label class="well"><span>السورة المقروءة</span><input name="{{ $name }}[surah]" list="surahs" maxlength="120" value="{{ $line['surah'] }}" placeholder="البقرة 1-20"></label>
                            <label class="well"><span>ملاحظة</span><input name="{{ $name }}[remark]" maxlength="200" value="{{ $line['remark'] }}"></label>
                            <div class="sm:col-span-3 flex flex-wrap gap-x-5">@foreach (['أداء ممتاز', 'مراجعة جيدة', 'يحتاج إلى تثبيت'] as $note)<button type="button" class="quiet" data-note>{{ $note }}</button>@endforeach</div>
                        </div></div>
                    </div>
                @endforeach
            </div>
            <div class="sticky bottom-24 lg:bottom-6 mt-4 flex justify-center pointer-events-none"><button class="act pointer-events-auto h-14! pe-2.5!" style="box-shadow:0 0 0 6px #e9efe6"><span id="att-left">{{ $admin ? 'حفظ التقرير' : 'إرسال التقرير إلى الإدارة' }}</span><i><x-icon name="paper-plane-tilt" /></i></button></div>
        </div>
    </form>
</x-layout.app>
