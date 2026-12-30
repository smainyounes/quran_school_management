{{-- A form or a file shown in the side drawer, or as a page of its own when opened directly --}}
@props(['title'])
@if (request()->header('X-Drawer'))
    <x-drawer :title="$title">{{ $slot }}</x-drawer>
@else
    <x-layout.app :title="$title"><div class="sheetbox max-w-2xl mx-auto"><h1 class="font-sans text-3xl mb-5">{{ $title }}</h1>{{ $slot }}</div></x-layout.app>
@endif
