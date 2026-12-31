@props(['title' => null])
@php
    use App\Support\Navigation;
    $club = App\Models\ClubSetting::current();
    $student = auth('student')->user();
    $user = $student ? null : auth('web')->user();
    $name = $student?->fullName() ?? $user->name;
    $main = Navigation::main();
    $phone = array_slice($main, 0, 4);
    $rest = array_merge(array_slice($main, 4), Navigation::extra());
    $unseen = $user ? App\Models\Activity::unseenBy($user)->exists() : false;
    $inPhone = collect($phone)->contains(fn ($n) => Navigation::isActive($n));
@endphp
<x-layout.base :title="$title">
    <header class="no-print max-w-[84rem] mx-auto px-4 sm:px-8 pt-5 flex items-center gap-4">
        <a href="{{ route('home') }}" class="flex items-center gap-3 min-w-0 flex-1 lg:flex-none lg:w-60"><img src="{{ asset('img/logo.webp') }}" alt="" width="400" height="398" class="object-contain w-14 h-14 sm:w-16 sm:h-16 flex-none"><span class="font-bold leading-snug text-[.8rem] sm:text-[.95rem]">{{ $club->name }}</span></a>
        <nav class="hidden lg:flex flex-1 justify-center gap-5 xl:gap-7" aria-label="الرئيسية">
            @foreach ($main as $item)
                <a href="{{ route($item['route']) }}" @if (Navigation::isActive($item)) aria-current="page" @endif @class(['h-11 flex items-center gap-2 text-[1.05rem] font-semibold', Navigation::isActive($item) ? 'text-ink' : 'text-mute hover:text-ink'])>@if (Navigation::isActive($item))<span class="stardot"></span>@endif{{ $item['label'] }}</a>
            @endforeach
        </nav>
        <div class="flex items-center lg:w-60 justify-end flex-none">
            @if ($user)<a href="{{ route('activities') }}" data-drawer class="round relative" aria-label="الإشعارات{{ $unseen ? '، يوجد جديد' : '' }}"><x-icon name="bell" />@if ($unseen)<span class="stardot absolute top-1.5 start-1.5 text-base"></span>@endif</a>@endif
            @if (Route::has('help'))<a class="round" href="{{ Navigation::helpUrl() }}" aria-label="شرح هذه الصفحة" title="شرح هذه الصفحة"><x-icon name="question" /></a>@endif
            <button type="button" class="flex items-center gap-2 ps-2" data-template="tpl-account" aria-label="حسابي"><x-arch :name="$name" /><span class="hidden xl:block font-semibold max-w-[8rem] truncate">{{ $user?->shortName() ?? $name }}</span></button>
        </div>
    </header>
    <main class="max-w-[84rem] mx-auto px-4 sm:px-8 pt-8 sm:pt-12 pb-32 lg:pb-16">{{ $slot }}</main>
    <nav class="no-print lg:hidden fixed bottom-3 inset-x-3 z-20 bg-ink text-white rounded-[1.8rem] p-1.5 flex" aria-label="التنقل">
        @foreach ($phone as $item)
            <a href="{{ route($item['route']) }}" @if (Navigation::isActive($item)) aria-current="page" @endif @class(['flex-1 rounded-[1.4rem] py-1.5 flex flex-col items-center text-xs font-semibold', 'bg-saf text-ink' => Navigation::isActive($item)])><span class="text-xl"><x-icon :name="$item['icon']" /></span>{{ $item['label'] }}</a>
        @endforeach
        @if ($rest)<button type="button" data-template="tpl-more" @class(['flex-1 rounded-[1.4rem] py-1.5 flex flex-col items-center text-xs font-semibold', 'bg-saf text-ink' => ! $inPhone])><span class="text-xl"><x-icon name="dots-three" /></span>المزيد</button>@endif
    </nav>
    <template id="tpl-install"><x-drawer title="ثبّت المنصة على هاتفك">
        <div class="flex items-center gap-4"><img src="{{ asset('img/icons/icon-192.png') }}" alt="" width="192" height="192" class="w-20 h-20 flex-none"><p class="text-lg">تفتحها من الشاشة الرئيسية بلمسة واحدة، مثل أي تطبيق.</p></div>
        <div data-way="button" class="flex items-center gap-6 mt-7"><x-act type="button" icon="download-simple" data-install>تثبيت</x-act><button type="button" class="quiet" data-close>ليس الآن</button></div>
        <div data-way="menu" class="mt-6"><ol class="space-y-4 text-lg">
            <li class="flex gap-3"><span class="stepno">1</span><span>افتح قائمة المتصفح <span class="inline-block align-middle text-2xl text-zel"><x-icon name="dots-three-vertical" /></span>.</span></li>
            <li class="flex gap-3"><span class="stepno">2</span><span>اختر «تثبيت التطبيق» أو «إضافة إلى الشاشة الرئيسية».</span></li>
            <li class="flex gap-3"><span class="stepno">3</span><span>أكّد الإضافة.</span></li></ol>
            <x-act type="button" class="mt-7" data-close>فهمت</x-act></div>
        <div data-way="apple" class="mt-6"><ol class="space-y-4 text-lg">
            <li class="flex gap-3"><span class="stepno">1</span><span>اضغط زر المشاركة <span class="inline-block align-middle text-2xl text-zel"><x-icon name="export" /></span> في المتصفح.</span></li>
            <li class="flex gap-3"><span class="stepno">2</span><span>اختر «إضافة إلى الشاشة الرئيسية» <span class="inline-block align-middle text-2xl text-zel"><x-icon name="plus-square" /></span>.</span></li>
            <li class="flex gap-3"><span class="stepno">3</span><span>اضغط «إضافة».</span></li></ol>
            <x-act type="button" class="mt-7" data-close>فهمت</x-act></div>
    </x-drawer></template>
    <template id="tpl-more"><x-drawer title="المزيد"><x-nav-links :items="$rest" /></x-drawer></template>
    <template id="tpl-account"><x-drawer :title="$name">
        <p class="text-mute mb-4">{{ $user?->role->label() ?? 'طالب' }}</p><x-nav-links :items="Navigation::extra()" />
        <div class="flex flex-col items-start mt-3"><button type="button" class="quiet" data-install-open hidden><x-icon name="device-mobile" />تثبيت المنصة على الهاتف</button><a href="{{ route('password.edit') }}" data-drawer class="quiet"><x-icon name="lock-key" />تغيير كلمة المرور</a>
        <form method="post" action="{{ route('logout') }}">@csrf<button class="quiet bad"><x-icon name="sign-out" />تسجيل الخروج</button></form></div></x-drawer></template>
</x-layout.base>
