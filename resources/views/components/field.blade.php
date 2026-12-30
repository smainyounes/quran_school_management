{{-- A labelled well. type: any input type, "select" (with options) or "textarea" --}}
@props(['name', 'label', 'type' => 'text', 'value' => null, 'options' => [], 'optional' => false, 'hint' => null, 'ltr' => false, 'placeholder' => null, 'box' => ''])
@php $current = old($name, $value); @endphp
<div class="{{ $box }}">
    <label @class(['well', 'err' => $errors->has($name)])><span>{{ $label }}@if ($optional) (اختياري)@endif</span>
        @if ($type === 'select')
            <select name="{{ $name }}" @required(! $optional) {{ $attributes }}>
                @if ($placeholder !== false)<option value="">{{ $placeholder ?? 'اختر' }}</option>@endif
                @foreach ($options as $key => $text)<option value="{{ $key }}" @selected((string) $key === (string) $current)>{{ $text }}</option>@endforeach
            </select><x-icon name="caret-down" />
        @elseif ($type === 'textarea')
            <textarea name="{{ $name }}" @required(! $optional) {{ $attributes }}>{{ $current }}</textarea>
        @else
            <input type="{{ $type }}" name="{{ $name }}" @if ($type !== 'password') value="{{ $current }}" @endif placeholder="{{ $placeholder }}" @required(! $optional) @if ($ltr) dir="ltr" style="text-align:right" @endif {{ $attributes }}>
        @endif
    </label>
    <p class="text-sm font-semibold text-pom mt-1 px-4" data-error="{{ $name }}" @if (! $errors->has($name)) hidden @endif>{{ $errors->first($name) }}</p>
    @if ($hint)<p class="text-sm text-mute mt-1 px-4">{{ $hint }}</p>@endif
</div>
