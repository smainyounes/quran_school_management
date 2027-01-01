@php $club = App\Models\ClubSetting::current(); $staff = $as === 'staff'; @endphp
<x-layout.base title="دخول المنصة">
    <main class="relative min-h-dvh bg-deep overflow-hidden grid place-items-center px-4 py-10">
        <svg viewBox="0 0 800 800" class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[max(100vw,125vh)] max-w-none" aria-hidden="true">
            @foreach ([170, 215, 260, 305, 350, 395] as $k => $r)@for ($i = 0; $i < 28 + $k * 8; $i++)@php $a = ($i + $k % 2 / 2) / (28 + $k * 8) * 2 * M_PI; @endphp<circle cx="{{ round(400 + $r * cos($a), 1) }}" cy="{{ round(400 + $r * sin($a), 1) }}" r="{{ 7 - $k * .6 }}" fill="{{ ($i * 7 + $k * 5) % 13 === 0 ? '#f4ad1f' : '#1b5a4a' }}" />@endfor @endforeach
        </svg>
        <section class="relative bg-white w-full max-w-[27rem] px-7 sm:px-10 py-8 text-center" style="border-radius:14rem 14rem 2.2rem 2.2rem">
            <img src="{{ asset('img/logo.webp') }}" alt="" width="400" height="398" class="object-contain w-44 h-44 mx-auto"><h1 class="sr-only">{{ $club->name }}</h1><p class="text-mute text-sm mt-1">{{ $club->parent }}</p>
            <nav class="flex justify-center mt-5" aria-label="نوع الحساب"><div class="pick"><a href="{{ route('login') }}" @if ($staff) aria-current="true" @endif>الإدارة والمعلمون</a><a href="{{ route('login', ['as' => 'student']) }}" @if (! $staff) aria-current="true" @endif>الطلاب</a></div></nav>
            <form method="post" action="{{ route('login') }}" class="mt-3 space-y-3 text-start">@csrf<input type="hidden" name="as" value="{{ $as }}">
                <x-field name="login" :label="$staff ? 'البريد الإلكتروني' : 'رقم التسجيل'" :type="$staff ? 'email' : 'text'" :inputmode="$staff ? 'email' : 'numeric'" dir="ltr" autocomplete="username" autofocus />
                <div class="relative"><x-field name="password" type="password" label="كلمة المرور" dir="ltr" autocomplete="current-password" /><button type="button" class="round absolute end-1.5 top-2" data-show-password aria-label="إظهار كلمة المرور"><x-icon name="eye" /></button></div>
                <label class="flex items-center gap-3 px-4 font-semibold"><input type="checkbox" name="remember" value="1" class="w-5 h-5 accent-zel"> أبقني داخلاً على هذا الجهاز</label>
                <button class="act w-full justify-between">دخول<i><x-icon name="arrow-left" /></i></button></form>
            <x-install-button class="mt-4" />
            <p class="text-sm text-mute mt-4">نسيت كلمة المرور؟ اطلب من الإدارة كلمة جديدة.</p>
            <div class="flex justify-center gap-6"><a class="quiet" href="{{ route('landing') }}">عن النادي</a><a class="quiet" href="{{ route('privacy') }}">سياسة الخصوصية</a></div>
        </section>
    </main>
    <x-install-sheet />
</x-layout.base>
