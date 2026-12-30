@php
    use App\Support\Arabic;
    $admin = auth()->user()->isAdmin();
    $title = $admin ? 'الطلاب' : 'طلابي';
@endphp
<x-layout.app :title="$title">
    <x-page-head :title="$title">{{ Arabic::students($total) }}، بمتوسط {{ Arabic::hizbs($average) }} لكل طالب
        @if ($admin)<x-slot:actions><x-act icon="plus" :href="route('students.create')" data-drawer>طالب جديد</x-act></x-slot:actions> @endif
    </x-page-head>
    <form data-live action="{{ route('students.index') }}" class="on-paper grid grid-cols-2 sm:grid-cols-[2fr_1fr_1fr] gap-3 mb-4">
        <label class="well col-span-2 sm:col-span-1"><span>بحث</span><input type="search" name="q" value="{{ request('q') }}" placeholder="اكتب اسماً أو رقماً"></label>
        <label class="well"><span>الحلقة</span><select name="circle"><option value="">الكل</option>@foreach ($circles as $id => $name)<option value="{{ $id }}" @selected(request('circle') == $id)>{{ $name }}</option>@endforeach</select><x-icon name="caret-down" /></label>
        <label class="well"><span>الترتيب</span><select name="sort">@foreach ($sorts as $key => $name)<option value="{{ $loop->first ? '' : $key }}" @selected(request('sort') === $key)>{{ $name }}</option>@endforeach</select><x-icon name="caret-down" /></label>
        <noscript><button class="quiet">بحث</button></noscript>
    </form>
    <div id="results">
        <div class="bg-white rounded-[2rem] p-2 sm:p-3" data-rows>
            @forelse ($students as $student)
                <a class="row grid-cols-[auto_1fr_auto] md:grid-cols-[auto_15rem_1fr_6rem]" href="{{ route('students.show', $student) }}" data-drawer>
                    <x-arch :name="$student->first_name" /><span class="min-w-0"><b class="block text-lg leading-snug">{{ $student->fullName() }}</b><span class="text-sm text-mute">{{ $student->circle->name }}، {{ $student->level->name }}</span></span>
                    <span class="col-span-3 md:col-span-1 order-last md:order-none"><x-strip :hizb="$student->hizb" /></span><b class="kufi text-zel text-end">{{ Arabic::hizbs($student->hizb) }}</b></a>
            @empty
                <x-nothing>{{ request()->hasAny(['q', 'circle']) ? 'لا نتائج مطابقة. جرّب كلمة أخرى.' : 'لا يوجد طلاب بعد' }}</x-nothing>
            @endforelse
        </div>
        <div class="flex items-center justify-center gap-6 pt-5" data-foot>
            @if ($students->total())<span class="text-mute">{{ $students->lastItem() }} من {{ $students->total() }} طالب</span>@endif
            @if ($students->hasMorePages())<a class="quiet" data-more href="{{ $students->nextPageUrl() }}">عرض المزيد</a>@endif
        </div>
    </div>
</x-layout.app>
