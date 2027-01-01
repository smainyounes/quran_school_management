{{-- A public page of plain text --}}
@props(['title', 'language' => 'ar'])
<x-layout.base :title="$title" public>
    <header class="max-w-3xl mx-auto px-5 sm:px-8 pt-6 flex items-center justify-between gap-4">
        <a href="{{ route('landing') }}" class="flex items-center gap-3 font-bold leading-snug text-sm sm:text-base"><img src="{{ asset('img/logo.webp') }}" alt="" width="400" height="398" class="object-contain w-14 h-14 flex-none">{{ App\Models\ClubSetting::current()->name }}</a>
        {{ $other }}
    </header>
    <main lang="{{ $language }}" dir="{{ $language === 'ar' ? 'rtl' : 'ltr' }}" class="max-w-3xl mx-auto px-5 sm:px-8 pt-10 pb-20 text-lg leading-loose [&_h2]:text-2xl [&_h2]:font-bold [&_h2]:mt-10 [&_h2]:mb-2 [&_ul]:list-disc [&_ul]:ps-6 [&_li]:mt-1 [&_p+p]:mt-3 [&_li]:marker:text-zel">
        {{ $slot }}
    </main>
</x-layout.base>
