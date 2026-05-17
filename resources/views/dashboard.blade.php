<x-layout.app>
    <div class="min-h-screen flex flex-col">
        <nav class="navbar bg-base-100/40 backdrop-blur-sm border-b border-white/5 px-4 md:px-8">
            <div class="flex-1 font-semibold tracking-wide">{{ config('app.name') }}</div>
            <div class="flex items-center gap-1">
                <x-button color="ghost" :href="route('links.create')" class="btn-sm">+ New Link</x-button>
                <x-button color="ghost" :href="route('profile')" class="btn-sm">Profile</x-button>
                <x-button color="ghost" :href="route('logout')" class="btn-sm">Logout</x-button>
            </div>
        </nav>

        <div class="flex-1 flex items-start justify-center py-12 px-4">
            <div class="text-center space-y-3 w-full max-w-sm">
                @if (session('message'))
                    <div class="alert alert-success text-sm mb-4">{{ session('message') }}</div>
                @endif

                <x-img src="storage/{{ $user->photo }}" alt="Profile Picture" />

                <div class="font-bold text-2xl tracking-wide">{{ $user->name }}</div>

                @if ($user->description)
                    <div class="text-sm opacity-60">{{ $user->description }}</div>
                @endif

                <ul class="space-y-2 pt-2">
                    @foreach ($links as $link)
                        <li class="flex items-center justify-center gap-2">
                            @unless ($loop->last)
                                <x-form :route="route('links.down', $link)" patch>
                                    <x-button color="ghost">
                                        <x-icons.arrow-down class="w-5 h-5" />
                                    </x-button>
                                </x-form>
                            @else
                                <x-button disabled color="ghost">
                                    <x-icons.arrow-down class="w-5 h-5" />
                                </x-button>
                            @endunless

                            @unless ($loop->first)
                                <x-form :route="route('links.up', $link)" patch>
                                    <x-button color="ghost">
                                        <x-icons.arrow-up class="w-5 h-5" />
                                    </x-button>
                                </x-form>
                            @else
                                <x-button disabled color="ghost">
                                    <x-icons.arrow-up class="w-5 h-5" />
                                </x-button>
                            @endunless

                            <x-button :href="route('links.edit', $link)" block outline color="info">
                                {{ $link->name }}
                            </x-button>

                            <x-form :route="route('links.destroy', $link)" delete onsubmit="return confirm('Tem certeza?')">
                                <x-button color="ghost">
                                    <x-icons.trash class="w-5 h-5" />
                                </x-button>
                            </x-form>
                        </li>
                    @endforeach
                </ul>

                @if ($links->isEmpty())
                    <p class="text-sm opacity-50 pt-4">
                        Nenhum link ainda. <x-a :href="route('links.create')">Crie o primeiro!</x-a>
                    </p>
                @endif
            </div>
        </div>
    </div>
</x-layout.app>
