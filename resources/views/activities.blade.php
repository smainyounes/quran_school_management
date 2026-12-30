<x-panel title="الإشعارات">
    @if ($activities->isEmpty())<x-nothing>لا إشعارات</x-nothing>@endif
    <ol>@foreach ($activities as $activity)
        <li class="flex gap-4 py-3"><span class="text-2xl text-zel mt-0.5"><x-icon :name="$activity->icon" /></span><span class="flex-1"><b>{{ $activity->text }}</b><span class="block text-sm text-mute">{{ App\Support\Arabic::day($activity->created_at) }} <bdi>{{ $activity->created_at->format('d/m/Y') }}</bdi>، <bdi>{{ $activity->created_at->format('H:i') }}</bdi></span></span>@if ($unseen->contains($activity->id))<span class="stardot mt-2" title="جديد"></span>@endif</li>
    @endforeach</ol>
</x-panel>
