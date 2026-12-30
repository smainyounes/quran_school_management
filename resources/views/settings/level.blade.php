<x-panel :title="$level->exists ? 'تعديل المستوى' : 'إضافة مستوى'">
    <form method="post" action="{{ $level->exists ? route('levels.update', $level) : route('levels.store') }}" novalidate>@csrf @if ($level->exists) @method('put') @endif
        <x-field name="name" label="الاسم" :value="$level->name" /><x-form-end /></form>
</x-panel>
