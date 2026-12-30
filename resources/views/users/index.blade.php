<x-layout.app title="الحسابات">
    <x-page-head title="الحسابات">الإدارة والمعلمون. أما الطلاب فيدخلون برقم التسجيل.
        <x-slot:actions><x-act icon="plus" :href="route('users.create')" data-drawer>حساب جديد</x-act></x-slot:actions>
    </x-page-head>
    <div class="bg-white rounded-[2rem] p-2 sm:p-3">
        @foreach ($users as $user)
            <div class="row md:grid-cols-[1fr_8rem_6rem_auto]">
                <div class="flex items-center gap-4"><x-arch :name="$user->name" /><div class="min-w-0"><b class="block text-lg leading-snug">{{ $user->name }}</b><bdi class="text-sm text-mute break-all">{{ $user->email }}</bdi></div></div>
                <span class="font-semibold max-md:ps-15">{{ $user->role->label() }}@unless ($user->active)<span class="md:hidden text-pom">، موقوف</span>@endunless</span><span @class(['font-semibold max-md:hidden', $user->active ? 'text-zel' : 'text-pom'])>{{ $user->active ? 'نشط' : 'موقوف' }}</span>
                <div class="flex flex-wrap gap-x-5 md:w-72 max-md:ps-15"><a class="quiet" href="{{ route('users.edit', $user) }}" data-drawer>تعديل</a>
                    @unless ($user->is(auth()->user()))<x-new-password :action="route('users.password', $user)" :name="$user->name" /><x-delete :action="route('users.destroy', $user)" confirm="سيُحذف حساب {{ $user->name }}." />@endunless
                </div>
            </div>
        @endforeach
    </div>
</x-layout.app>
