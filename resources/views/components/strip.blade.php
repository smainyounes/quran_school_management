@props(['hizb'])
<span class="strip" role="img" aria-label="{{ $hizb }} من 60 حزباً">@for ($i = 0; $i < 60; $i++)<b @class(['on' => $i < $hizb])></b>@endfor</span>
