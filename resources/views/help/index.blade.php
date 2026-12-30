<x-layout.app title="دليل الاستعمال">
    <x-page-head title="دليل الاستعمال">اختر ما تريد القيام به. كل موضوع خطوات قصيرة مع صور.
        <x-slot:actions><x-act icon="printer" :href="route('help.print')" target="_blank">طباعة الدليل كاملاً</x-act></x-slot:actions>
    </x-page-head>
    <div class="bg-white rounded-[2rem] p-2 sm:p-3 grid lg:grid-cols-2 gap-x-4">@foreach ($topics as $id => $topic)<a class="row grid-cols-[auto_1fr_auto] py-5!" href="{{ route('help', $id) }}"><span class="arch text-2xl!" aria-hidden="true"><x-icon :name="$topic['icon']" /></span><span><b class="block text-xl">{{ $topic['title'] }}</b><span class="text-mute">{{ $topic['sub'] }}</span></span><span class="text-zel"><x-icon name="arrow-left" /></span></a>@endforeach</div>
</x-layout.app>
