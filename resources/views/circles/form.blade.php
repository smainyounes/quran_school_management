<x-panel :title="$circle->exists ? 'تعديل الحلقة' : 'إضافة حلقة جديدة'">
    <form method="post" action="{{ $circle->exists ? route('circles.update', $circle) : route('circles.store') }}" class="grid gap-3" novalidate>@csrf @if ($circle->exists) @method('put') @endif
        <x-field name="name" label="اسم الحلقة" :value="$circle->name" />
        <x-field name="teacher_id" type="select" label="المعلم" :value="$circle->teacher_id" :options="$teachers" placeholder="بدون معلم" optional />
        <x-form-end /></form>
</x-panel>
