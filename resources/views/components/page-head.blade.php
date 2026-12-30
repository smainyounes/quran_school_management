@props(['title'])
<div class="flex flex-wrap items-end justify-between gap-x-8 gap-y-4 mb-8">
    <div class="max-w-2xl"><h1 class="text-4xl sm:text-5xl leading-tight!">{{ $title }}</h1>@if ($slot->isNotEmpty())<p class="text-mute text-lg mt-1">{{ $slot }}</p>@endif</div>
    @isset($actions)<div class="flex flex-wrap items-center gap-5">{{ $actions }}</div>@endisset
</div>
