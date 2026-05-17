@props(['value', 'name' => null])

<div class="flex flex-col gap-1 w-full">
    <textarea name="{{ $name }}" {{ $attributes }} class="textarea w-full">{{ $value }}</textarea>
    @if ($name)
        @error($name)
            <span class="text-error text-sm px-1">{{ $message }}</span>
        @enderror
    @endif
</div>
