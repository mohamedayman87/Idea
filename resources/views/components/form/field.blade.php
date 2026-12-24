@props([
    'label' => false,
    'name',
    'type' => 'text',
    'hint' => null,
])

<div class="space-y-1.5">
    @if ($label)
        <label for="{{ $name }}" class="label mb-0">{{ $label }}</label>
    @endif

    @if ($type === 'textarea')
        <textarea
            name="{{ $name }}"
            id="{{ $name }}"
            @error($name)
                aria-invalid="true"
                aria-describedby="{{ $name }}-error"
            @enderror
            {{ $attributes->except('value')->class(['textarea']) }}
        >{{ old($name, $attributes->get('value')) }}</textarea>
    @else
        <input
            type="{{ $type }}"
            id="{{ $name }}"
            name="{{ $name }}"
            @if ($type !== 'password')
                value="{{ old($name, $attributes->get('value')) }}"
            @endif
            @error($name)
                aria-invalid="true"
                aria-describedby="{{ $name }}-error"
            @enderror
            {{ $attributes->except('value')->class(['input']) }}
        >
    @endif

    @if ($hint && ! $errors->has($name))
        <p class="text-xs text-muted-foreground">{{ $hint }}</p>
    @endif

    @error($name)
        <p id="{{ $name }}-error" class="flex items-center gap-1.5 text-xs font-medium text-red-400">
            <svg class="size-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
            </svg>
            <span>{{ $message }}</span>
        </p>
    @enderror
</div>
