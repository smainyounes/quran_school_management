<x-layout.base title="دليل الاستعمال" class="bg-white!" data-autoprint>
    <main class="max-w-[60rem] mx-auto p-6 print:p-0 print:max-w-none">
        <div class="no-print flex items-center gap-6 mb-8"><x-act type="button" icon="printer" data-print>طباعة</x-act><a class="quiet" href="{{ route('help') }}">العودة إلى الدليل</a></div>
        @foreach ($topics as $topic)<article class="help-print"><h1 class="text-3xl text-zel">{{ $topic['title'] }}</h1><p class="text-mute mb-5">{{ $topic['sub'] }}</p>@include('help.body', ['sizes' => ['d']])</article>@endforeach
    </main>
</x-layout.base>
