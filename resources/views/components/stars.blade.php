@props(['hizb', 'next' => false])
<div {{ $attributes->class('stars dark') }} role="img" aria-label="{{ $hizb }} من 60 حزباً">@for ($i = 0; $i < 60; $i++)<b @class(['on' => $i < $hizb, 'next' => $next && $i === $hizb])>{{ $i + 1 }}</b>@endfor</div>
