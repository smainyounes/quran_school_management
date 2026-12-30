@props(['title'])
<div class="flex items-start justify-between gap-4 px-6 sm:px-8 pt-7 pb-2"><h2 class="text-3xl font-bold">{{ $title }}</h2><button type="button" class="round bg-paper" data-close aria-label="إغلاق"><x-icon name="x" /></button></div>
<div class="px-6 sm:px-8 pt-3 pb-10">{{ $slot }}</div>
