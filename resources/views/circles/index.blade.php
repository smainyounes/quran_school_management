@php use App\Support\Arabic; @endphp
<x-layout.app title="الحلقات">
    <x-page-head title="الحلقات">كل مقعد طالب، ولونه حضوره في آخر حصة
        <x-slot:actions><x-act icon="plus" :href="route('circles.create')" data-drawer>حلقة جديدة</x-act></x-slot:actions>
    </x-page-head>
    <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-6">
        @foreach ($circles as $circle)
            @php $n = $circle->students->count(); @endphp
            <article class="sheetbox">
                <div class="max-w-[17rem] mx-auto"><x-ring :students="$circle->students" :statuses="$circle->latestReport?->statuses() ?? []" link><b class="kufi text-5xl font-bold leading-none">{{ $n }}</b><span class="text-mute">{{ $n >= 3 && $n <= 10 ? 'طلاب' : 'طالباً' }}</span></x-ring></div>
                <h2 class="text-2xl font-bold mt-5">{{ $circle->name }}</h2>
                <p class="text-mute">{{ $circle->teacherName() }}@if ($n)، متوسط الحفظ {{ Arabic::hizbs((int) round($circle->students->avg('hizb'))) }} @endif</p>
                <div class="flex gap-6 mt-2">
                    @if ($n && Route::has('attendance'))<a class="quiet" href="{{ route('attendance', ['circle' => $circle->id]) }}">تسجيل الحضور</a>@endif
                    <a class="quiet" href="{{ route('circles.edit', $circle) }}" data-drawer>تعديل</a>
                    <x-delete :action="route('circles.destroy', $circle)" confirm="ستُحذف {{ $circle->name }} مع تقاريرها نهائياً." />
                </div>
            </article>
        @endforeach
    </div>
    @if ($circles->isEmpty())<x-nothing>أضف أول حلقة لتبدأ</x-nothing>@endif
</x-layout.app>
