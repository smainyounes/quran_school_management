<x-panel :title="$teacher->exists ? 'تعديل بيانات المعلم' : 'إضافة معلم جديد'">
    <form method="post" action="{{ $teacher->exists ? route('teachers.update', $teacher) : route('teachers.store') }}" class="grid grid-cols-2 gap-3" novalidate>@csrf @if ($teacher->exists) @method('put') @endif
        <x-field box="col-span-2" name="name" label="الاسم الكامل" :value="$teacher->name" />
        <x-field box="col-span-2" name="email" type="email" label="البريد الإلكتروني" :value="$teacher->email" ltr />
        <x-field name="phone" type="tel" label="الهاتف" :value="$teacher->phone" optional ltr />
        <x-field name="specialty" label="التخصص" :value="$teacher->specialty" optional />
        <x-form-end /></form>
</x-panel>
