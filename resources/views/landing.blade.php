@php
    $in = $club->town ? " في $club->town" : '';
    $tel = preg_replace('/[^\d+]/', '', (string) $club->phone);
    $whatsapp = $club->whatsappNumber();
    $summary = "حلقات لتحفيظ القرآن الكريم ومراجعته وتجويده{$in}، مع متابعة يومية لكل طالب.";
@endphp
<x-layout.base class="landing" public>
    <x-slot:head>
        <meta name="description" content="{{ $summary }}">
        <link rel="canonical" href="{{ route('landing') }}">
        <meta property="og:type" content="website"><meta property="og:locale" content="ar_DZ"><meta property="og:url" content="{{ route('landing') }}">
        <meta property="og:title" content="{{ $club->name }}"><meta property="og:description" content="{{ $summary }}"><meta property="og:image" content="{{ asset('img/logo.png') }}">
        @vite('resources/js/landing.js')
    </x-slot:head>
<header class="bg-deep text-white"><div class="max-w-[84rem] mx-auto px-5 sm:px-8 pt-5 flex items-center gap-6">
  <a href="#top" class="font-bold leading-snug flex-1 lg:flex-none lg:max-w-[15rem]">{{ $club->name }}</a>
  <nav class="hidden lg:flex flex-1 justify-center gap-8 font-semibold text-mint" aria-label="أقسام الصفحة"><a class="hover:text-white" href="#about">النادي</a><a class="hover:text-white" href="#path">طريق الختم</a><a class="hover:text-white" href="#session">الحصة</a><a class="hover:text-white" href="#follow">المتابعة</a><a class="hover:text-white" href="#join">التسجيل</a></nav>
  <a class="font-semibold underline underline-offset-8 decoration-2 decoration-saf whitespace-nowrap" href="{{ route('login') }}">دخول المنصة</a></div>
  <section id="top" class="max-w-[84rem] mx-auto px-5 sm:px-8 pt-10 pb-16 lg:py-16 grid lg:grid-cols-[1.1fr_1fr] gap-x-12 gap-y-10 items-center">
    <div class="lg:order-2 relative w-full max-w-[21rem] sm:max-w-[27rem] lg:max-w-[33rem] mx-auto"><svg viewBox="0 0 200 200" class="w-full overflow-visible" role="img" aria-label="حلقة من الطلاب فيها مقعد شاغر"><path d="M90 22V11a10 10 0 0 1 20 0v11z" fill="#fff"/>@for ($i = 0; $i < 27; $i++)@php $a = deg2rad(18 + ($i + .5) / 27 * 324); $x = round(100 + 88 * sin($a), 2); $y = round(100 - 88 * cos($a), 2); @endphp<circle @if ($i === 13) class="open-seat" r="8.4" style="fill:#f4ad1f" @else class="seat" r="6.6" style="--i:{{ $i < 13 ? $i : 26 - $i }};fill:#a5e3c4" @endif cx="{{ $x }}" cy="{{ $y }}" />@endfor</svg><img src="{{ asset('img/logo.webp') }}" alt="شعار {{ $club->name }}" width="400" height="398" class="absolute inset-[17%] w-[66%] h-[66%] object-contain"></div>
    <div class="text-center lg:text-start"><h1 class="text-5xl sm:text-7xl leading-[1.25]!">في الحلقة <span class="text-saf">مقعد</span><br>ينتظرك</h1>
      <p class="text-xl sm:text-2xl mt-6 max-w-xl mx-auto lg:mx-0 leading-relaxed">حلقات لحفظ القرآن الكريم ومراجعته وتجويده{{ $in }}، يعرف فيها المعلم أين وصل كل طالب.</p>
      <div class="flex flex-wrap items-center justify-center lg:justify-start gap-x-7 gap-y-3 mt-9"><x-act icon="arrow-down" href="#join" class="bg-white! text-ink!">كيف أسجّل؟</x-act><a class="quiet text-white!" href="#path">احسب طريقك إلى الختم</a></div></div>
  </section></header>
<main>
  <section id="about" class="max-w-[84rem] mx-auto px-5 sm:px-8 py-20 lg:py-28 grid lg:grid-cols-[1.3fr_1fr] gap-12 items-start">
    <div><p class="lead text-3xl sm:text-5xl leading-[1.6]! text-zel">«خيركم من تعلّم القرآن وعلّمه»</p><p class="text-mute mt-3">حديث شريف، رواه البخاري</p></div>
    <div class="text-lg leading-loose"><p>{{ $club->name }} نادٍ لتعليم القرآن الكريم{{ $in }}{{ $club->parent ? '، '.$club->parent : '' }}.</p>@if ($club->sheikh)<h2 class="text-xl font-bold mt-8 mb-2">من هو الشيخ قبورة محمد؟</h2><p class="whitespace-pre-line">{{ $club->sheikh }}</p>@endif</div>
  </section>

  <section id="path" class="px-3 sm:px-6"><div class="bg-white rounded-[2.5rem] max-w-[86rem] mx-auto px-5 sm:px-12 py-14 lg:py-20 grid lg:grid-cols-[1fr_1.15fr] gap-12 items-center">
    <div><h2 class="lead text-4xl sm:text-5xl leading-tight!">ستون حزباً، خطوة بعد خطوة</h2><p class="text-lg text-mute mt-4">حرّك المؤشر إلى ما تحفظه اليوم، واختر سرعتك.</p>
      <label class="block mt-8"><span class="flex justify-between items-baseline font-semibold"><span>أحفظ الآن</span><output id="have" class="text-2xl font-bold text-zel"></output></span><input id="hizb" type="range" min="0" max="59" value="6" class="slide mt-3"></label>
      <p class="font-semibold mt-7 mb-1" id="pace-l">حزب جديد كل</p><div class="pick flex-wrap!" role="group" aria-labelledby="pace-l"><button type="button" data-p="0.5" aria-pressed="false">أسبوعين</button><button type="button" data-p="1" aria-pressed="true">شهر</button><button type="button" data-p="2" aria-pressed="false">شهرين</button></div>
      <p class="mt-8 text-lg" aria-live="polite">تختم القرآن الكريم بإذن الله بعد<b id="left" class="block text-3xl sm:text-4xl font-bold text-zel mt-1"></b></p></div>
    <div id="map" class="stars light" role="img" aria-label="خريطة الأحزاب الستين">@for ($i = 1; $i <= 60; $i++)<b>{{ $i }}</b>@endfor</div></div></section>

  <section id="session" class="max-w-[84rem] mx-auto px-5 sm:px-8 py-20 lg:py-28"><h2 class="lead text-4xl sm:text-5xl">ماذا يحدث في الحصة؟</h2>
    <ol class="session mt-12 grid md:grid-cols-4 gap-x-8 gap-y-10">@foreach ([['الاستظهار', 'يقرأ الطالب على معلمه ما حفظه، فيصحح له النطق والوقف.'], ['المراجعة', 'يعود إلى ما حفظه من قبل حتى يثبت ولا ينساه.'], ['الحفظ الجديد', 'يتلقى الآيات الجديدة من معلمه مع أحكام تجويدها.'], ['التسجيل', 'يدوّن المعلم الحضور والحزب والسورة وملاحظته في المنصة.']] as [$step, $text])<li class="relative"><span class="step-star kufi">{{ $loop->iteration }}</span><h3 class="text-2xl font-bold mt-5">{{ $step }}</h3><p class="text-lg text-mute mt-1">{{ $text }}</p></li>@endforeach</ol></section>

  <section id="follow" class="bg-deep text-white overflow-hidden"><div class="max-w-[84rem] mx-auto px-5 sm:px-8 pt-20 lg:pt-24 grid lg:grid-cols-[1fr_1.2fr] gap-12 items-end">
    <div class="pb-4 lg:pb-24"><h2 class="lead text-4xl sm:text-5xl leading-snug!">كل حزب محفوظ يظهر نجمة</h2><p class="text-xl mt-5 leading-relaxed text-mint">لكل طالب حساب يرى فيه ما حفظه، وهدفه القادم، وحضوره، وملاحظة معلمه بعد كل حصة. يمكن للولي أن يتابع معه من الهاتف.</p><div class="mt-8"><x-act icon="arrow-left" href="{{ route('login') }}" class="bg-white! text-ink!">دخول المنصة</x-act></div><p class="text-sm text-mint mt-6">الأسماء في الصور تجريبية.</p></div>
    <div class="relative h-[26rem] sm:h-[34rem]"><img src="{{ asset('img/help/att-teacher-d.webp') }}" alt="شاشة تسجيل الحضور لدى المعلم" loading="lazy" class="absolute top-10 left-0 w-[58rem] max-w-none rounded-t-[1.6rem] hidden sm:block" style="transform:translateX(-22%)"><img src="{{ asset('img/help/me-student-m.webp') }}" alt="صفحة الطالب على الهاتف: ما حفظه وهدفه القادم" loading="lazy" class="absolute top-0 left-1/2 -translate-x-1/2 sm:left-auto sm:translate-x-0 sm:right-0 w-[19rem] sm:w-[17rem] rounded-t-[2rem]" style="box-shadow:0 0 0 8px #10261e"></div></div></section>

  <section id="join" class="max-w-[84rem] mx-auto px-5 sm:px-8 py-20 lg:py-28 grid lg:grid-cols-2 gap-14">
    <div><h2 class="lead text-4xl sm:text-5xl">كيف أسجّل؟</h2><p class="text-xl mt-5 leading-relaxed">اتصل بالنادي أو زره في أوقات الحلقات. يستمع المعلم إلى الطالب ليعرف مستواه، ثم يوجهه إلى الحلقة المناسبة.</p>
      @if ($tel || $whatsapp)<div class="flex flex-wrap gap-5 mt-8">@if ($tel)<x-act icon="phone" href="tel:{{ $tel }}">اتصل بالنادي</x-act>@endif @if ($whatsapp)<a class="quiet" href="https://wa.me/{{ $whatsapp }}">راسلنا على واتساب</a>@endif</div>@endif</div>
    <dl class="grid sm:grid-cols-2 gap-x-8 gap-y-9">
      @if ($tel)<div><dt class="flex items-center gap-2 text-mute font-semibold"><span class="text-2xl text-zel"><x-icon name="phone" /></span>الهاتف</dt><dd class="text-xl font-bold mt-2"><a class="underline underline-offset-8 decoration-saf" href="tel:{{ $tel }}"><bdi dir="ltr">{{ $club->phone }}</bdi></a></dd></div>@endif
      @if ($club->address || $club->town)<div><dt class="flex items-center gap-2 text-mute font-semibold"><span class="text-2xl text-zel"><x-icon name="map-pin" /></span>العنوان</dt><dd class="text-xl font-bold mt-2">{{ $club->address ?: $club->town }}</dd></div>@endif
      @if ($club->hours)<div><dt class="flex items-center gap-2 text-mute font-semibold"><span class="text-2xl text-zel"><x-icon name="clock" /></span>أوقات الحلقات</dt><dd class="text-xl font-bold mt-2">{{ $club->hours }}</dd></div>@endif
      @if ($club->email)<div><dt class="flex items-center gap-2 text-mute font-semibold"><span class="text-2xl text-zel"><x-icon name="envelope" /></span>البريد الإلكتروني</dt><dd class="text-xl font-bold mt-2 break-all"><a class="underline underline-offset-8 decoration-saf" href="mailto:{{ $club->email }}"><bdi>{{ $club->email }}</bdi></a></dd></div>@endif
    </dl></section>
</main>
<footer class="bg-ink text-white"><div class="max-w-[84rem] mx-auto px-5 sm:px-8 py-10 flex flex-wrap items-center gap-6"><img src="{{ asset('img/logo.webp') }}" alt="" width="400" height="398" loading="lazy" class="w-24 h-24 object-contain"><div class="flex-1 min-w-[14rem]"><b class="block">{{ $club->name }}</b><span class="text-mint">{{ $club->parent }}</span></div>@if ($club->facebook)<a class="font-semibold underline underline-offset-8 decoration-saf" href="{{ $club->facebook }}">فيسبوك</a>@endif<a class="font-semibold underline underline-offset-8 decoration-saf" href="{{ route('login') }}">دخول المنصة</a><a class="font-semibold underline underline-offset-8 decoration-saf" href="{{ route('privacy') }}">سياسة الخصوصية</a><x-credit class="basis-full border-t border-white/15 pt-6 text-center text-mint" /></div></footer>
</x-layout.base>
