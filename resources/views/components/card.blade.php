@props([
    'idea',
    'href' => null,
    'stages' => ['pending', 'in_progress', 'finished'],
    'maxLinks' => 2,
])

@php
    $links = $idea->links;
    for ($i = 0; $i < 2 && is_string($links); $i++) {
        $links = json_decode($links, true);
    }

    $links = collect(is_array($links) ? $links : [])
        ->filter(fn($url) => is_string($url)
            && preg_match('#^https?://#i', $url)
            && filter_var($url, FILTER_VALIDATE_URL))
        ->values();

    $visibleLinks = $links->take($maxLinks);
    $hiddenCount = $links->count() - $visibleLinks->count();

    $imageUrl = filled($idea->image_path) ? asset('storage/' . ltrim($idea->image_path, '/')) : null;

    $status = $idea->status instanceof \BackedEnum ? $idea->status->value : $idea->status->label();
    $position = array_search($status, $stages, true);
    $filled = $position === false ? 0 : $position + 1;
    $isFinished = $filled === count($stages);
    $statusLabel = ucfirst(str_replace(['_', '-'], ' ', $status));

    $tone = [
        'pending' => [
            'bar' => 'bg-amber-400',
            'text' => 'text-amber-300',
            'dot' => 'bg-amber-400',
            'badge' => 'bg-amber-400/10 text-amber-300 ring-amber-400/20',
            'hover' => 'hover:border-amber-400/35',
        ],
        'in_progress' => [
            'bar' => 'bg-sky-400',
            'text' => 'text-sky-300',
            'dot' => 'bg-sky-400',
            'badge' => 'bg-sky-400/10 text-sky-300 ring-sky-400/20',
            'hover' => 'hover:border-sky-400/35',
        ],
        'finished' => [
            'bar' => 'bg-emerald-400',
            'text' => 'text-emerald-300',
            'dot' => 'bg-emerald-400',
            'badge' => 'bg-emerald-400/10 text-emerald-300 ring-emerald-400/20',
            'hover' => 'hover:border-emerald-400/35',
        ],
    ][$status] ?? [
        'bar' => 'bg-primary',
        'text' => 'text-primary',
        'dot' => 'bg-primary',
        'badge' => 'bg-primary/10 text-primary ring-primary/20',
        'hover' => 'hover:border-primary/40',
    ];

    $hasLoadedSteps = $idea->relationLoaded('step') && $idea->step->isNotEmpty();
    $stepsTotal = $hasLoadedSteps ? $idea->step->count() : 0;
    $stepsDone = $hasLoadedSteps ? $idea->step->where('finished', true)->count() : 0;
@endphp

<article {{ $attributes->class([
    'group relative flex flex-col overflow-hidden rounded-2xl border border-border bg-card/75 backdrop-blur-sm',
    'shadow-[0_1px_0_0_oklch(1_0_0/0.04)_inset,0_12px_30px_-18px_oklch(0_0_0/0.7)]',
    'transition-all duration-200 motion-reduce:transition-none',
    'hover:-translate-y-0.5 hover:bg-card-elevated/90 hover:shadow-[0_1px_0_0_oklch(1_0_0/0.07)_inset,0_20px_40px_-20px_oklch(0_0_0/0.85)]',
    $tone['hover'],
    'has-[.card-link:focus-visible]:ring-2 has-[.card-link:focus-visible]:ring-primary/60 has-[.card-link:focus-visible]:ring-offset-2 has-[.card-link:focus-visible]:ring-offset-background',
]) }}>
    @if ($imageUrl)
        <figure class="relative aspect-[16/10] overflow-hidden border-b border-border/80 bg-muted">
            <img src="{{ $imageUrl }}" alt="" loading="lazy" decoding="async"
                 class="size-full object-cover transition-transform duration-500 ease-out motion-reduce:transition-none motion-safe:group-hover:scale-[1.04]">
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-card/70 via-transparent to-transparent"></div>
            <span class="absolute left-3.5 top-3.5 inline-flex items-center gap-1.5 rounded-full bg-background/75 px-2.5 py-1 text-[11px] font-medium backdrop-blur-md ring-1 {{ $tone['badge'] }}">
                <span class="size-1.5 rounded-full {{ $tone['dot'] }}" aria-hidden="true"></span>
                {{ $statusLabel }}
            </span>
        </figure>
    @endif

    <div class="flex flex-1 flex-col gap-4 p-5 sm:p-6">
        <div class="space-y-2.5">
            @if (! $imageUrl)
                <div class="flex items-center justify-between gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[11px] font-medium ring-1 {{ $tone['badge'] }}">
                        <span class="size-1.5 rounded-full {{ $tone['dot'] }}" aria-hidden="true"></span>
                        {{ $statusLabel }}
                    </span>

                    @if ($hasLoadedSteps)
                        <span class="text-[11px] font-medium tabular-nums text-muted-foreground">
                            {{ $stepsDone }}/{{ $stepsTotal }} steps
                        </span>
                    @endif
                </div>
            @endif

            <h3 class="text-lg font-semibold leading-snug tracking-tight text-foreground text-balance transition-colors group-hover:text-primary">
                @if ($href)
                    <a href="{{ $href }}"
                       class="card-link outline-none after:absolute after:inset-0">
                        {{ $idea->title }}
                    </a>
                @else
                    {{ $idea->title }}
                @endif
            </h3>

            @if (filled($idea->description))
                <p class="{{ $imageUrl ? 'line-clamp-2' : 'line-clamp-3' }} text-sm leading-relaxed text-muted-foreground">
                    {{ $idea->description }}
                </p>
            @else
                <p class="text-sm italic text-muted-foreground/55">No description yet.</p>
            @endif
        </div>

        @if ($visibleLinks->isNotEmpty())
            <ul class="flex flex-wrap items-center gap-1.5">
                @foreach ($visibleLinks as $url)
                    <li class="min-w-0">
                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer"
                           class="relative z-10 inline-flex max-w-44 items-center gap-1.5 rounded-full border border-border bg-background/50 px-2.5 py-1 text-xs text-muted-foreground transition-colors hover:border-border-strong hover:bg-foreground/10 hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/60 motion-reduce:transition-none">
                            <svg class="size-3 shrink-0 opacity-70" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" />
                                <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" />
                            </svg>
                            <span class="truncate">{{ preg_replace('/^www\./i', '', (string) parse_url($url, PHP_URL_HOST)) }}</span>
                            <span class="sr-only">(opens in a new tab)</span>
                        </a>
                    </li>
                @endforeach

                @if ($hiddenCount > 0)
                    <li class="px-1 text-xs text-muted-foreground">+{{ $hiddenCount }} more</li>
                @endif
            </ul>
        @endif

        <footer class="mt-auto flex items-center justify-between gap-3 border-t border-border/70 pt-4 text-xs text-muted-foreground">
            <div class="flex items-center gap-2.5">
                <span class="flex w-14 gap-1" aria-hidden="true">
                    @foreach ($stages as $index => $stage)
                        <span @class([
                            'h-1.5 flex-1 rounded-full transition-colors',
                            $tone['bar'] => $index < $filled,
                            'bg-foreground/12' => $index >= $filled,
                        ])></span>
                    @endforeach
                </span>
                @if ($isFinished)
                    <span class="inline-flex items-center gap-1 font-medium text-emerald-300">
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.75"
                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 6 9 17l-5-5" />
                        </svg>
                        Done
                    </span>
                @elseif ($idea->created_at)
                    <time datetime="{{ $idea->created_at->toIso8601String() }}"
                          title="{{ $idea->created_at->format('M j, Y, g:i A') }}">
                        {{ $idea->created_at->diffForHumans() }}
                    </time>
                @endif
            </div>

            <span class="inline-flex items-center gap-1 text-xs font-medium text-muted-foreground/80 transition-all group-hover:translate-x-0.5 group-hover:text-foreground">
                Open
                <svg class="size-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M7.5 4.5 13 10l-5.5 5.5" />
                </svg>
            </span>
        </footer>
    </div>
</article>
