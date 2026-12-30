@props(['icon' => 'check', 'href' => null, 'type' => 'submit'])
@if ($href)
<a href="{{ $href }}" {{ $attributes->class('act') }}>{{ $slot }}<i><x-icon :name="$icon" /></i></a>
@else
<button type="{{ $type }}" {{ $attributes->class('act') }}>{{ $slot }}<i><x-icon :name="$icon" /></i></button>
@endif
