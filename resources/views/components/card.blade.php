{{--
Idea card

Usage:
<x-idea.card :idea="$idea" :href="route('idea.show', $idea)" />

Props:
idea App\Models\Idea (required)
href Where the card goes when clicked. Without it the card is not a link.
stages Ordered statuses. The progress track fills up to the idea's current status.
maxLinks How many link chips to show before collapsing into "+N more".
--}}
@props([
    'idea',
    'href' => null,
    'stages' => ['pending', 'in_progress', 'finished'],
    'maxLinks' => 2,
])

@php
    // `links` may be a real array (with an array cast) or a JSON string (without one).
    // Decode up to twice so a double-encoded value doesn't break the card.
    $links = $idea->links;
    for ($i = 0; $i < 2 && is_string($links); $i++) {
        $links = json_decode($links, true);
    }

    // Only ever render http(s) URLs, so a stored "javascript:" value can't become a link.
    $links = collect(is_array($links) ? $links : [])
        ->filter(fn($url) => is_string($url)
            && preg_match('#^https?://#i', $url)
            && filter_var($url, FILTER_VALIDATE_URL))
        ->values();

    $visibleLinks = $links->take($maxLinks);
    $hiddenCount = $links->count() - $visibleLinks->count();

    // Cover image. The path is stored relative to the public disk (e.g. "Images/abc.jpg"),
    // so it is served through the /storage symlink.
    $imageUrl = filled($idea->image_path) ? asset('storage/' . ltrim($idea->image_path, '/')) : null;

    $status = $idea->status->label();
    $position = array_search($status, $stages, true);
    $filled = $position === false ? 0 : $position + 1;
    $isFinished = $filled === count($stages);
    $statusLabel = ucfirst(str_replace(['_', '-'], ' ', $status));

    // Same colors as the status filter on the ideas page. Full class names are
    // written out so Tailwind can see them.
    $tone = [
        'pending' => ['bar' => 'bg-amber-500', 'text' => 'text-amber-600 dark:text-amber-400'],
        'in_progress' => ['bar' => 'bg-sky-500', 'text' => 'text-sky-600 dark:text-sky-400'],
        'finished' => ['bar' => 'bg-emerald-500', 'text' => 'text-emerald-600 dark:text-emerald-400'],
    ][$status] ?? ['bar' => 'bg-foreground', 'text' => 'text-foreground'];
@endphp

{{-- No padding on the article itself: the image runs edge to edge at the top,
and the text sits in its own padded wrapper below. --}}
<article {{ $attributes->class([
    'group relative flex flex-col overflow-hidden rounded-2xl border border-foreground/15 bg-background',
    'transition-colors duration-150 motion-reduce:transition-none',
    'hover:border-foreground/40 hover:bg-foreground/[0.02]',
    'has-[.card-link:focus-visible]:ring-2 has-[.card-link:focus-visible]:ring-foreground/50 has-[.card-link:focus-visible]:ring-offset-2 has-[.card-link:focus-visible]:ring-offset-background',
]) }}>
    @if ($imageUrl)
        {{-- Decorative: the title below already names the idea, so alt is empty.
        The muted background shows while the image loads or if it fails. --}}
        <figure class="aspect-video overflow-hidden border-b border-foreground/10 bg-foreground/5">
            <img src="{{ $imageUrl }}" alt="" loading="lazy" decoding="async"
                class="size-full object-cover transition-transform duration-300 ease-out motion-reduce:transition-none motion-safe:group-hover:scale-[1.03]">
        </figure>
    @endif

    <div class="flex flex-1 flex-col gap-5 p-6">
        <div class="space-y-2.5">
            <h3 class="text-lg font-semibold leading-snug tracking-tight text-balance">
                @if ($href)
                    {{-- Stretched link: the ::after layer makes the whole card clickable
                    (image included) without nesting anchors, so the link chips below still work. --}}
                    <a href="{{ $href }}"
                        class="card-link underline-offset-4 outline-none after:absolute after:inset-0 group-hover:underline">{{ $idea->title }}</a>
                @else
                    {{ $idea->title }}
                @endif
            </h3>

            @if (filled($idea->description))
                <p class="{{ $imageUrl ? 'line-clamp-2' : 'line-clamp-3' }} text-sm leading-relaxed text-muted-foreground">
                    {{ $idea->description }}
                </p>
            @endif
        </div>

        @if ($visibleLinks->isNotEmpty())
            <ul class="flex flex-wrap items-center gap-1.5">
                @foreach ($visibleLinks as $url)
                    <li class="min-w-0">
                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer"
                            class="relative z-10 inline-flex max-w-44 items-center gap-1.5 rounded-full bg-foreground/5 px-2.5 py-1 text-xs text-muted-foreground transition-colors hover:bg-foreground/10 hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-foreground/50 motion-reduce:transition-none">
                            <svg class="size-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" />
                                <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" />
                            </svg>
                            <span
                                class="truncate">{{ preg_replace('/^www\./i', '', (string) parse_url($url, PHP_URL_HOST)) }}</span>
                            <span class="sr-only">(opens in a new tab)</span>
                        </a>
                    </li>
                @endforeach

                @if ($hiddenCount > 0)
                    <li class="px-1 text-xs text-muted-foreground">+{{ $hiddenCount }} more</li>
                @endif
            </ul>
        @endif

        <footer
            class="mt-auto flex flex-wrap items-center justify-between gap-x-4 gap-y-2 border-t border-foreground/10 pt-4 text-xs text-muted-foreground">
            {{-- The track is a real sequence (pending, in progress, finished), so it earns its place.
            It is the one colored element on the card; everything else stays neutral. --}}
            <span class="flex items-center gap-2.5">
                <span class="flex w-14 gap-0.5" aria-hidden="true">
                    @foreach ($stages as $index => $stage)
                        <span @class([
                            'h-1.5 flex-1 rounded-full',
                            $tone['bar'] => $index < $filled,
                            'bg-foreground/15' => $index >= $filled,
                        ])></span>
                    @endforeach
                </span>
                <span class="inline-flex items-center gap-1 font-medium {{ $tone['text'] }}">
                    @if ($isFinished)
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 6 9 17l-5-5" />
                        </svg>
                    @endif
                    <span class="sr-only">Status:</span>
                    {{ $statusLabel }}
                </span>
            </span>

            @if ($idea->created_at)
                <time datetime="{{ $idea->created_at->toIso8601String() }}"
                    title="{{ $idea->created_at->format('M j, Y, g:i A') }}">Added
                    {{ $idea->created_at->diffForHumans() }}</time>
            @endif
        </footer>
    </div>
</article>