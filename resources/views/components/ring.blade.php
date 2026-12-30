{{-- The halaqa: one seat per student, the teacher's place at the top. statuses: student id => AttendanceStatus --}}
@props(['students', 'statuses' => [], 'dark' => false, 'link' => false, 'jump' => false])
@php
    $n = count($students);
    $two = $n > 34;
@endphp
<div {{ $attributes->class(['ring-box relative aspect-square w-full']) }}>
    <svg viewBox="0 0 200 200" @class(['halaqa w-full h-full overflow-visible', 'dark' => $dark]) role="img" aria-label="حلقة من {{ App\Support\Arabic::students($n) }}">
        <path d="M91 23v-9a9 9 0 0 1 18 0v9z" fill="var(--t)" />
        @foreach ($students as $student)
            @php
                $i = $loop->index;
                $inner = $two && $i % 2;
                $count = $two ? (int) ceil($n / 2) : $n;
                $k = $two ? intdiv($i, 2) : $i;
                $radius = $inner ? 66 : 86;
                $size = min(8, M_PI * $radius / ($count + 3) * .74);
                $angle = deg2rad(18 + ($k + .5) / $count * 324);
                $status = $statuses[$student->id] ?? null;
            @endphp
            <circle class="seat {{ $status?->value }}" style="--i:{{ $i }}" data-seat="{{ $student->id }}" @if ($link) data-drawer="{{ route('students.show', $student) }}" @endif
                cx="{{ round(100 + $radius * sin($angle), 1) }}" cy="{{ round(100 - $radius * cos($angle), 1) }}" r="{{ round($size - .6, 1) }}"><title>{{ $student->fullName() }}@if ($status)، {{ $status->label() }}@endif</title></circle>
        @endforeach
    </svg>
    <div class="absolute inset-[24%] grid place-content-center text-center pointer-events-none">{{ $slot }}</div>
</div>
