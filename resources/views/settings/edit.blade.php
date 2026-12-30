<x-layout.app title="إعدادات النادي">
    <x-page-head title="إعدادات النادي">تظهر هذه البيانات في المنصة وفي التقارير المطبوعة وفي الصفحة التعريفية</x-page-head>
    <form method="post" action="{{ route('settings.update') }}" class="on-paper grid sm:grid-cols-2 gap-3 mb-10" novalidate>@csrf @method('put')
        <x-field box="sm:col-span-2" name="name" label="اسم النادي" :value="$club->name" />
        <x-field name="parent" label="الجهة التابع لها" :value="$club->parent" optional />
        <x-field name="school_year" label="السنة الدراسية" :value="$club->school_year" />
        <div class="sm:col-span-2 mt-6"><h2 class="text-2xl font-bold">الصفحة التعريفية</h2><p class="text-mute">يراها كل زائر للموقع. ما تتركه فارغاً لا يظهر فيها. <a class="font-semibold text-zel underline underline-offset-4" href="{{ url('/') }}" target="_blank">افتح الصفحة</a></p>
            @if ($missing)<p class="mt-2 flex gap-3 font-semibold"><span class="stardot mt-2"></span><span>لم تُضف بعد: {{ implode('، ', $missing) }}.</span></p>@endif</div>
        <x-field name="town" label="البلدة" :value="$club->town" optional />
        <x-field name="address" label="العنوان" :value="$club->address" optional />
        <x-field name="phone" type="tel" label="الهاتف" :value="$club->phone" optional ltr />
        <x-field name="whatsapp" type="tel" label="واتساب" :value="$club->whatsapp" optional ltr />
        <x-field name="email" type="email" label="البريد الإلكتروني" :value="$club->email" optional ltr />
        <x-field name="facebook" type="url" label="رابط صفحة فيسبوك" :value="$club->facebook" optional ltr />
        <x-field box="sm:col-span-2" name="hours" label="أوقات الحلقات" :value="$club->hours" optional />
        <x-field box="sm:col-span-2" name="sheikh" type="textarea" label="نبذة عن الشيخ قبورة محمد رحمه الله" :value="$club->sheikh" optional />
        <x-form-end />
    </form>
    <section class="sheetbox lg:max-w-2xl"><div class="flex justify-between items-center"><h2 class="text-2xl font-bold">المستويات</h2><a class="quiet" href="{{ route('levels.create') }}" data-drawer><x-icon name="plus" />إضافة</a></div>
        <ul class="mt-2">@foreach ($levels as $level)<li class="flex flex-wrap items-center gap-x-4 py-1"><span class="stardot"></span><span class="flex-1 font-semibold text-lg">{{ $level->name }} <span class="text-mute text-sm font-normal">{{ App\Support\Arabic::students($level->students_count) }}</span></span><a class="quiet" href="{{ route('levels.edit', $level) }}" data-drawer>تعديل</a><x-delete :action="route('levels.destroy', $level)" confirm="سيُحذف {{ $level->name }}." /></li>@endforeach</ul></section>
</x-layout.app>
