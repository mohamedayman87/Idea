@props(['label', 'name', 'type' => 'text'])

<div class="space-y-2">
    <label for="{{ $name }}" class="label">{{ $label }}</label>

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
        {{ $attributes->except('value')->class([
            'input',
            'border-red-500 focus:border-red-500 focus:ring-red-500' => $errors->has($name),
        ]) }}
    >

    @error($name)
        <p id="{{ $name }}-error" class="text-sm text-red-500">
            {{ $message }}
        </p>
    @enderror
</div>