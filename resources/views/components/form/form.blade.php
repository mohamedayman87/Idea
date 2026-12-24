@props([
    'title',
    'description' => null,
    'eyebrow' => null,
])

<div class="relative flex min-h-[calc(100dvh-10rem)] items-center justify-center py-12">
    {{-- Soft decorative glow behind the card --}}
    <div class="pointer-events-none absolute inset-x-0 top-1/2 -z-10 mx-auto h-72 max-w-lg -translate-y-1/2 rounded-full bg-primary/8 blur-3xl" aria-hidden="true"></div>

    <div class="animate-fade-up w-full max-w-md">
        <div class="surface-card rounded-3xl p-7 sm:p-9">
            <div class="text-center">
                @if ($eyebrow)
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-primary/25 bg-primary/10 px-3 py-1 text-xs font-medium text-primary">
                        {{ $eyebrow }}
                    </span>
                @endif

                <h1 class="mt-3 text-2xl font-semibold tracking-tight text-foreground sm:text-3xl">{{ $title }}</h1>

                @if ($description)
                    <p class="mt-2 text-sm leading-relaxed text-muted-foreground">{{ $description }}</p>
                @endif
            </div>

            <div class="mt-8">
                {{ $slot }}
            </div>
        </div>

        @isset($footer)
            <div class="mt-5 text-center text-sm text-muted-foreground">
                {{ $footer }}
            </div>
        @endisset
    </div>
</div>
