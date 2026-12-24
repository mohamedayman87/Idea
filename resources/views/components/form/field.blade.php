@props(['label' => false, 'name', 'type' => 'text' ])

<div class="space-y-2">
    @if($label)
    <label for="{{ $name }}" class="label">{{ $label }}</label>
    @endif

    @if ($type=="textarea")
        <textarea name="{{ $name }}" id="{{ $name }}" class="textarea" {{ $attributes }}>{{ old($name) }}</textarea>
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
        {{ $attributes->except('value')->class([
            'input',
            'border-red-500 focus:border-red-500 focus:ring-red-500' => $errors->has($name),
            ]) }}
    >
    @endif
    
    @error($name)
        <p id="{{ $name }}-error" class="text-sm text-red-500">
            {{ $message }}
        </p>
    @enderror
</div>