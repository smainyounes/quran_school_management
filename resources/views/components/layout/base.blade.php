@props(['title' => null, 'public' => false])
@php $club = App\Models\ClubSetting::current(); @endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0a3a2f">
    <title>{{ $title ? "{$title}، " : '' }}{{ $club->name }}</title>
    <link rel="icon" type="image/webp" href="{{ asset('img/logo.webp') }}">
    @unless ($public)
        <meta name="robots" content="noindex">
        <link rel="manifest" href="{{ route('manifest', absolute: false) }}">
        <link rel="apple-touch-icon" href="{{ asset('img/icons/apple-180.png') }}">
        <meta name="apple-mobile-web-app-title" content="النادي القرآني">
        {{-- The browser may offer this before the scripts are ready --}}
        <script>addEventListener('beforeinstallprompt', function (e) { e.preventDefault(); window.installPrompt = e; dispatchEvent(new Event('install-ready')); });</script>
    @endunless
    {{ $head ?? '' }}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body {{ $attributes }}>
    {{ $slot }}
    <div role="status" aria-live="polite" class="no-print fixed top-4 inset-x-0 z-50 flex flex-col items-center gap-2 pointer-events-none px-4">
        @foreach (['status' => false, 'problem' => true] as $key => $bad)
            @if (session($key))
                <div data-toast @class(['pointer-events-auto rounded-full ps-2 pe-6 py-2 font-semibold text-white flex items-center gap-3', $bad ? 'bg-pom' : 'bg-ink'])>
                    <span @class(['grid place-items-center w-9 h-9 flex-none rounded-full', $bad ? 'bg-white text-pom' : 'bg-saf text-ink'])><x-icon :name="$bad ? 'warning' : 'check'" /></span>{{ session($key) }}</div>
            @endif
        @endforeach
    </div>
    <template id="tpl-problem"><div class="pointer-events-auto rounded-full ps-2 pe-6 py-2 font-semibold text-white flex items-center gap-3 bg-pom"><span class="grid place-items-center w-9 h-9 flex-none rounded-full bg-white text-pom"><x-icon name="warning" /></span><span data-text></span></div></template>
    <dialog id="drawer"></dialog>
    <template id="tpl-confirm"><x-drawer title="هل أنت متأكد؟"><p class="text-lg" data-text></p><div class="flex items-center gap-6 mt-7"><x-act type="button" icon="check" class="bad" data-yes>نعم، متأكد</x-act><button type="button" class="quiet" data-close>تراجع</button></div></x-drawer></template>
    @if (session('credentials'))
        <template id="tpl-credentials"><x-drawer title="بيانات الدخول">
            <p class="text-lg">سلّم هذه البيانات إلى <b>{{ session('credentials.name') }}</b>. لن تظهر كلمة المرور مرة أخرى.</p>
            <dl class="mt-6 rounded-3xl bg-deep text-white p-6 space-y-4"><div><dt class="text-mint text-sm">اسم الدخول</dt><dd class="text-xl font-semibold break-all"><bdi>{{ session('credentials.login') }}</bdi></dd></div><div><dt class="text-mint text-sm">كلمة المرور</dt><dd class="text-3xl font-semibold tracking-wider"><bdi>{{ session('credentials.password') }}</bdi></dd></div></dl>
            <x-act type="button" class="mt-7" data-close>تم</x-act></x-drawer></template>
    @endif
</body>
</html>
