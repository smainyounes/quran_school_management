@props(['submit' => 'حفظ'])
<div class="col-span-full"><p class="font-semibold text-pom mb-3" data-failed hidden>تعذّر الحفظ. تحقق من الاتصال ثم أعد المحاولة.</p>
    <div class="flex flex-wrap items-center gap-6 pt-3"><x-act>{{ $submit }}</x-act>@if (request()->header('X-Drawer'))<button type="button" class="quiet" data-close>إلغاء</button>@endif</div></div>
