<x-layout.app :title="$topic['title']">
    <a class="quiet mb-2" href="{{ route('help') }}"><x-icon name="arrow-right" />كل المواضيع</a>
    <x-page-head :title="$topic['title']">{{ $topic['sub'] }}
        @isset($topic['go'])<x-slot:actions><x-act icon="arrow-left" :href="route($topic['go'])">افتح الصفحة</x-act></x-slot:actions> @endisset
    </x-page-head>
    @include('help.body', ['sizes' => ['m', 'd']])
    @if ($next)<a class="row grid-cols-[1fr_auto] bg-white p-6! rounded-[2rem]!" href="{{ route('help', $next) }}"><span><span class="text-mute">الموضوع التالي</span><b class="block text-xl">{{ $nextTopic['title'] }}</b></span><span class="text-2xl text-zel"><x-icon name="arrow-left" /></span></a>@endif
</x-layout.app>
