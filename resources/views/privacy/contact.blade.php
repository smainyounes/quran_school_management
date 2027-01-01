{{-- How to reach the club, from its settings --}}
<ul>
    @if ($club->email)<li>{{ $email }}: <a class="font-semibold text-zel underline underline-offset-4 break-all" href="mailto:{{ $club->email }}"><bdi>{{ $club->email }}</bdi></a></li>@endif
    @if ($club->phone)<li>{{ $phone }}: <a class="font-semibold text-zel underline underline-offset-4" href="tel:{{ preg_replace('/[^\d+]/', '', $club->phone) }}"><bdi dir="ltr">{{ $club->phone }}</bdi></a></li>@endif
    <li>{{ $visit }}: <bdi>{{ implode('، ', array_filter([$club->name, $club->address, $club->town])) }}</bdi></li>
</ul>
