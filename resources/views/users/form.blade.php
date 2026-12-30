<x-panel :title="$user->exists ? 'تعديل الحساب' : 'إضافة حساب'">
    <form method="post" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}" class="grid grid-cols-2 gap-3" novalidate>@csrf @if ($user->exists) @method('put') @endif
        <x-field box="col-span-2" name="name" label="الاسم الكامل" :value="$user->name" />
        <x-field box="col-span-2" name="email" type="email" label="البريد الإلكتروني" :value="$user->email" ltr />
        <x-field name="role" type="select" label="الدور" :value="$user->role?->value" :options="['admin' => 'مدير النظام', 'teacher' => 'معلم']" />
        <x-field name="active" type="select" label="الحالة" :value="(int) $user->active" :options="['1' => 'نشط', '0' => 'موقوف']" :placeholder="false" />
        <x-form-end /></form>
</x-panel>
