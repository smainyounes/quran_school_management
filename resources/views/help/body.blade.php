{{-- One topic. sizes: which screenshots to show, "m" on phones and "d" on wide screens --}}
@php
    use App\Enums\AttendanceStatus;
    $pictures = App\Support\Guide::pictures();
    $role = App\Support\Navigation::role();
    $both = count($sizes) > 1;
@endphp
@if ($topic['faq'])<div class="max-w-3xl">@foreach ($topic['faq'] as $question)<section class="mb-7"><h2 class="text-xl font-bold">{{ $question[0] }}</h2><p class="text-lg text-mute mt-1">{{ $question[1] }}</p></section>@endforeach</div>@endif
@foreach ($topic['parts'] as $part)
    @php $narrow = $part['narrow'] ?? false; @endphp
    <section @class(['help-part grid gap-x-10 gap-y-5 items-start mb-14', $narrow ? 'lg:grid-cols-[1fr_26rem]' : 'lg:grid-cols-[21rem_1fr]'])>
        <div @class(['lg:sticky lg:top-6' => ! $narrow])>
            @isset($part['title'])<h2 class="text-2xl font-bold mb-4">{{ $part['title'] }}</h2>@endisset
            <ol class="space-y-4">@foreach ($part['steps'] as $step)<li class="flex gap-3 text-lg leading-relaxed"><span class="stepno mt-0.5">{{ $loop->iteration }}</span><span>{!! $step[1] !!}</span></li>@endforeach</ol>
            @isset($part['legend'])<div class="mt-6"><b>معاني الألوان</b><p class="flex flex-wrap gap-x-5 gap-y-1 mt-1">@foreach (AttendanceStatus::cases() as $status)<span class="flex items-center gap-2"><x-past :statuses="[$status]" />{{ $status->label() }}</span>@endforeach</p></div>@endisset
            @isset($part['note'])<p class="mt-6 text-mute flex gap-3"><span class="stardot mt-2"></span><span>{{ $part['note'] }}</span></p>@endisset
        </div>
        @foreach ($sizes as $size)
            @php $key = "{$part['shot']}-$role-$size"; $picture = $pictures[$key] ?? null; @endphp
            @if ($picture)
                <figure @class(['relative', 'max-w-[24rem] w-full mx-auto' => $size === 'm' || $narrow, 'lg:hidden' => $both && $size === 'm', 'hidden lg:block' => $both && $size === 'd'])><img src="{{ asset("img/help/$key.webp") }}?v={{ $picture['v'] }}" width="{{ $picture['w'] }}" height="{{ $picture['h'] }}" @if ($both) loading="lazy" @endif alt="صورة توضيحية: {{ $part['title'] ?? $topic['title'] }}" class="w-full h-auto block rounded-[1.5rem] helpshot">
                    @foreach ($part['steps'] as $step)@if ($mark = $picture['marks'][$step[0]] ?? null)<span class="pin" style="left:{{ $mark[0] }}%;top:{{ $mark[1] }}%"><span class="stepno">{{ $loop->iteration }}</span></span>@endif @endforeach
                </figure>
            @endif
        @endforeach
    </section>
@endforeach
