<x-panel title="تغيير كلمة المرور">
    <form method="post" action="{{ route('password.update') }}" class="grid gap-3">@csrf @method('put')
        <x-field name="current" type="password" label="كلمة المرور الحالية" autocomplete="current-password" ltr />
        <x-field name="password" type="password" label="كلمة المرور الجديدة" autocomplete="new-password" hint="8 أحرف أو أكثر" ltr />
        <x-field name="password_confirmation" type="password" label="أعد كتابة كلمة المرور الجديدة" autocomplete="new-password" ltr />
        <x-form-end submit="تغيير" /></form>
</x-panel>
