@php use App\Support\Arabic; $club = App\Models\ClubSetting::current(); @endphp
<x-layout.base title="تقرير {{ $date->format('d-m-Y') }}" class="bg-white!" data-autoprint>
    <main class="max-w-[50rem] mx-auto p-6 print:p-0 print:max-w-none">
        <div class="no-print flex items-center gap-6 mb-8"><x-act type="button" icon="printer" data-print>طباعة</x-act><a class="quiet" href="{{ route('reports', ['date' => $date->format('Y-m-d'), 'circle' => $reports[0]->circle_id]) }}">العودة إلى التقارير</a></div>
        <header class="flex items-center gap-4 mb-2"><img src="{{ asset('img/logo.webp') }}" alt="" class="w-20 h-20 object-contain"><div><p class="font-bold text-xl">{{ $club->name }}</p><p>السنة الدراسية <bdi>{{ $club->school_year }}</bdi></p><p>تقرير الحضور والمتابعة، {{ Arabic::day($date) }} <bdi>{{ $date->format('d/m/Y') }}</bdi></p></div></header>
        @foreach ($reports as $report)
            <h2 class="plist-h text-lg font-bold mt-5 mb-1">{{ $report->circle->name }}، {{ $report->circle->teacherName() }}، حضر {{ $report->came }} من {{ $report->total }}</h2>
            <table class="plist"><thead><tr><th>الطالب</th><th>الحضور</th><th>الحزب</th><th>السورة</th><th>ملاحظة</th></tr></thead><tbody>
                @foreach ($report->attendances->sortBy('student_id') as $line)<tr><td>{{ $line->student->fullName() }}</td><td>{{ $line->status->label() }}</td><td>{{ $line->hizb }}</td><td>{{ $line->surah }}</td><td>{{ $line->remark }}</td></tr>@endforeach
            </tbody></table>
        @endforeach
    </main>
</x-layout.base>
