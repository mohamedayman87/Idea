@props([
    'href' => url('/ideas'),
    'label' => 'Back to ideas',
])

<a href="{{ $href }}"
   {{ $attributes->class([
       'group -ml-2 inline-flex items-center gap-1.5 rounded-full px-2.5 py-1.5 text-sm font-medium text-muted-foreground',
       'transition-colors hover:bg-foreground/5 hover:text-foreground',
       'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary',
   ]) }}>
    <svg class="size-4 transition-transform group-hover:-translate-x-0.5" viewBox="0 0 20 20" fill="none"
         stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12.5 4.5 7 10l5.5 5.5" />
    </svg>
    <span>{{ $label }}</span>
</a>
