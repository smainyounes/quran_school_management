@php $student = $person instanceof App\Models\Student; @endphp
<x-panel title="حذف الحساب">
    @if ($person->deletion_requested_at)
        <p class="text-lg">طلبت حذف حسابك يوم <bdi>{{ $person->deletion_requested_at->format('d/m/Y') }}</bdi>. تنفّذ الإدارة الطلب خلال 30 يوماً على الأكثر.</p>
        <form method="post" action="{{ route('account.deletion') }}" class="mt-6">@csrf @method('delete')<x-act icon="arrow-right">إلغاء الطلب</x-act></form>
    @else
        <p class="text-lg">{{ $student ? 'تُحذف نهائياً بياناتك وسجل حضورك وحفظك وملاحظات معلميك.' : 'تُحذف نهائياً بياناتك الشخصية، وتبقى تقارير حلقاتك دون اسمك.' }} لا يمكن استرجاعها بعد ذلك.</p>
        <p class="text-mute mt-2">تنفّذ الإدارة الطلب خلال 30 يوماً على الأكثر، ويمكنك إلغاؤه قبل ذلك.</p>
        <form method="post" action="{{ route('account.deletion') }}" class="grid gap-3 mt-6">@csrf
            <x-field name="password" type="password" label="كلمة المرور للتأكيد" autocomplete="current-password" ltr />
            <p class="font-semibold text-pom" data-failed hidden>تعذّر الإرسال. تحقق من الاتصال ثم أعد المحاولة.</p>
            <div class="flex flex-wrap items-center gap-6 pt-3"><x-act icon="trash" class="bad">اطلب حذف حسابي</x-act>@if (request()->header('X-Drawer'))<button type="button" class="quiet" data-close>تراجع</button>@endif</div></form>
    @endif
</x-panel>
