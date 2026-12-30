@props(['statuses'])
<span class="past" role="img" aria-label="{{ collect($statuses)->map->label()->implode('، ') }}">@foreach ($statuses as $status)<i class="{{ $status->value }}"></i>@endforeach</span>
