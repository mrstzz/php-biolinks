<x-layout.app>
    <div class="min-h-screen flex items-center justify-center py-12 px-4">
        <div class="text-center space-y-3 w-full max-w-sm">
            <x-img src="storage/{{ $user->photo }}" alt="{{ $user->name }}" />

            <div class="font-bold text-2xl tracking-wide">{{ $user->name }}</div>

            @if ($user->description)
                <div class="text-sm opacity-60">{{ $user->description }}</div>
            @endif

            <ul class="space-y-3 pt-2">
                @foreach ($user->links as $link)
                    <li>
                        <x-button href="{{ $link->link }}" block outline color="info" target="_blank">
                            {{ $link->name }}
                        </x-button>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</x-layout.app>
