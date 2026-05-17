@props(['name', 'prefix' => null])

<div class="flex flex-col gap-1 w-full">
    <label class="input flex items-center gap-2 w-full">
        @if ($prefix)
            <span class="text-sm opacity-50 shrink-0">{{ $prefix }}</span>
        @endif
        <input class="grow" name="{{ $name }}" {{ $attributes }} />
    </label>
    @error($name)
        <span class="text-error text-sm px-1">{{ $message }}</span>
    @enderror
</div>
