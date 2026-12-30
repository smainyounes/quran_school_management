@if (request()->header('X-Drawer'))
    @include('students.file')
@else
    <x-layout.app :title="$student->fullName()"><div class="max-w-2xl mx-auto bg-white rounded-[2rem] overflow-hidden">@include('students.file')</div></x-layout.app>
@endif
