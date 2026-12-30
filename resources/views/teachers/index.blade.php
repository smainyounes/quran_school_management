@php use App\Support\Arabic; @endphp
<x-layout.app title="المعلمون">
    <x-page-head title="المعلمون">كل معلم والحلقات التي يشرف عليها
        <x-slot:actions><x-act icon="plus" :href="route('teachers.create')" data-drawer>معلم جديد</x-act></x-slot:actions>
    </x-page-head>
    <div class="bg-white rounded-[2rem] p-2 sm:p-3">
        @forelse ($teachers as $teacher)
            <article class="row md:grid-cols-[1fr_1fr_auto] py-5!">
                <div class="flex items-center gap-4"><x-arch :name="$teacher->name" /><div class="min-w-0"><h2 class="text-xl font-bold">{{ $teacher->name }} @unless ($teacher->active)<span class="text-pom text-sm">(موقوف)</span>@endunless</h2><p class="text-mute text-sm">{{ $teacher->specialty ?: 'دون تخصص محدد' }}</p><p class="text-sm break-all flex flex-wrap gap-x-4"><bdi>{{ $teacher->email }}</bdi><bdi dir="ltr">{{ $teacher->phone }}</bdi></p></div></div>
                <div class="flex flex-wrap gap-5">
                    @forelse ($teacher->circles as $circle)
                        <div class="flex items-center gap-3"><span class="w-20"><x-ring :students="$circle->students" :statuses="$circle->latestReport?->statuses() ?? []" /></span><span><b class="block">{{ $circle->name }}</b><span class="text-sm text-mute">{{ Arabic::students($circle->students->count()) }}</span></span></div>
                    @empty
                        <span class="text-mute">لم تُسند إليه حلقة بعد</span>
                    @endforelse
                </div>
                <div class="flex flex-wrap gap-x-5"><a class="quiet" href="{{ route('teachers.edit', $teacher) }}" data-drawer>تعديل</a><x-new-password :action="route('users.password', $teacher)" :name="$teacher->name" />
                    <x-delete :action="route('users.destroy', $teacher)" :confirm="'سيُحذف حساب '.$teacher->name.'.'.($teacher->circles->isEmpty() ? '' : ' ستبقى حلقاته دون معلم إلى أن تسندها إلى معلم آخر.')" /></div>
            </article>
        @empty
            <x-nothing>أضف أول معلم</x-nothing>
        @endforelse
    </div>
</x-layout.app>
