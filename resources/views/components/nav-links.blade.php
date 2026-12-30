@props(['items'])
<div class="-mx-3">@foreach ($items as $item)<a href="{{ route($item['route']) }}" class="row flex! text-lg font-semibold"><span class="text-2xl text-zel"><x-icon :name="$item['icon']" /></span>{{ $item['label'] }}</a>@endforeach</div>
