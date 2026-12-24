@props(['duration' => 5000])

@php
    $types = [
        'success' => [
            'icon' => 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
            'border' => 'border-emerald-500/30',
            'iconBg' => 'bg-emerald-500/15 text-emerald-400 ring-1 ring-emerald-500/25',
            'bar' => 'bg-emerald-400',
            'title' => 'Success',
        ],
        'error' => [
            'icon' => 'm9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
            'border' => 'border-red-500/30',
            'iconBg' => 'bg-red-500/15 text-red-400 ring-1 ring-red-500/25',
            'bar' => 'bg-red-400',
            'title' => 'Something went wrong',
        ],
        'warning' => [
            'icon' => 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.008v.008H12v-.008Z',
            'border' => 'border-amber-500/30',
            'iconBg' => 'bg-amber-500/15 text-amber-400 ring-1 ring-amber-500/25',
            'bar' => 'bg-amber-400',
            'title' => 'Heads up',
        ],
        'info' => [
            'icon' => 'm11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z',
            'border' => 'border-sky-500/30',
            'iconBg' => 'bg-sky-500/15 text-sky-400 ring-1 ring-sky-500/25',
            'bar' => 'bg-sky-400',
            'title' => 'Notice',
        ],
    ];
@endphp

<div
    aria-live="polite"
    class="pointer-events-none fixed inset-x-0 top-20 z-50 flex flex-col items-center gap-3 px-4 sm:items-end sm:px-6"
>
    @foreach ($types as $key => $t)
        @session($key)
            <div
                x-data="{ show: true, width: 100 }"
                x-init="
                    $nextTick(() => width = 0);
                    setTimeout(() => show = false, {{ $duration }});
                "
                x-show="show"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="translate-y-2 opacity-0 sm:translate-x-4 sm:translate-y-0"
                x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                role="alert"
                class="pointer-events-auto relative w-full max-w-sm overflow-hidden rounded-2xl border {{ $t['border'] }} bg-card/95 shadow-2xl shadow-black/50 backdrop-blur-xl"
            >
                <div class="flex items-start gap-3 p-4">
                    <div class="flex size-9 shrink-0 items-center justify-center rounded-xl {{ $t['iconBg'] }}">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $t['icon'] }}" />
                        </svg>
                    </div>

                    <div class="min-w-0 flex-1 pt-0.5">
                        <p class="text-sm font-semibold text-foreground">{{ $t['title'] }}</p>
                        <p class="mt-0.5 text-sm leading-snug text-muted-foreground">{{ $value }}</p>
                    </div>

                    <button
                        type="button"
                        @click="show = false"
                        class="-m-1 rounded-lg p-1.5 text-muted-foreground transition-colors hover:bg-foreground/10 hover:text-foreground focus-visible:outline-2 focus-visible:outline-primary"
                        aria-label="Dismiss"
                    >
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div
                    class="absolute bottom-0 left-0 h-0.5 {{ $t['bar'] }}"
                    :style="`width: ${width}%; transition: width {{ $duration }}ms linear`"
                ></div>
            </div>
        @endsession
    @endforeach
</div>
