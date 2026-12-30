@props(['action', 'confirm', 'label' => 'حذف'])
<form method="post" action="{{ $action }}" data-confirm="{{ $confirm }}">@csrf @method('delete')<button class="quiet bad">{{ $label }}</button></form>
