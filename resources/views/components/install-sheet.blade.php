{{-- How to install the platform. auto: also offered by itself, not only through the button --}}
@props(['auto' => false])
<template id="tpl-install" @if ($auto) data-auto @endif><x-drawer title="ثبّت المنصة على هاتفك">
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
