@php
    $statusValue = $idea->status instanceof \BackedEnum ? $idea->status->value : (string) $idea->status;
    $statusKey = str_replace('-', '_', strtolower($statusValue));

    $statuses = [
        'pending' => [
            'label' => 'Pending',
            'step' => 1,
            'bar' => 'bg-amber-400',
            'text' => 'text-amber-300',
            'dot' => 'bg-amber-400',
            'badge' => 'bg-amber-400/10 text-amber-300 ring-amber-400/25',
            'glow' => 'bg-amber-400/8',
        ],
        'in_progress' => [
            'label' => 'In progress',
            'step' => 2,
            'bar' => 'bg-sky-400',
            'text' => 'text-sky-300',
            'dot' => 'bg-sky-400',
            'badge' => 'bg-sky-400/10 text-sky-300 ring-sky-400/25',
            'glow' => 'bg-sky-400/8',
        ],
        'finished' => [
            'label' => 'Finished',
            'step' => 3,
            'bar' => 'bg-emerald-400',
            'text' => 'text-emerald-300',
            'dot' => 'bg-emerald-400',
            'badge' => 'bg-emerald-400/10 text-emerald-300 ring-emerald-400/25',
            'glow' => 'bg-emerald-400/8',
        ],
    ];
    $currentKey = array_key_exists($statusKey, $statuses) ? $statusKey : 'pending';
    $current = $statuses[$currentKey];

    $links = $idea->links;
    for ($i = 0; $i < 2 && is_string($links); $i++) {
        $links = json_decode($links, true);
    }
    $links = collect(is_array($links) ? $links : [])
        ->filter(fn($link) => is_string($link)
            && preg_match('#^https?://#i', $link)
            && filter_var($link, FILTER_VALIDATE_URL))
        ->values();

    $steps = $idea->step;
    $stepsTotal = $steps->count();
    $stepsDone = $steps->where('finished', true)->count();
    $stepsPercent = $stepsTotal > 0 ? (int) round(($stepsDone / $stepsTotal) * 100) : 0;

    $isOwner = auth()->id() === $idea->user_id;
@endphp

<x-layout :title="$idea->title">
    <article class="relative py-10 md:py-14">
        {{-- Subtle status-tinted ambient glow --}}
        <div class="pointer-events-none absolute -top-6 left-1/4 -z-10 h-64 w-96 rounded-full {{ $current['glow'] }} blur-3xl" aria-hidden="true"></div>

        <x-back />

        {{-- Header: badge, title, metadata, and progress rail --}}
        <header class="animate-fade-up mt-7">
            <div class="flex flex-wrap items-center gap-3">
                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-medium ring-1 {{ $current['badge'] }}">
                    <span class="size-1.5 rounded-full {{ $current['dot'] }}" aria-hidden="true"></span>
                    {{ $current['label'] }}
                </span>

                <span class="text-xs text-muted-foreground" title="{{ $idea->created_at->format('F j, Y \a\t g:i A') }}">
                    Added {{ $idea->created_at->diffForHumans() }}
                </span>
            </div>

            <h1 class="mt-5 max-w-4xl text-balance text-4xl font-semibold leading-[1.08] tracking-tight text-foreground sm:text-5xl">
                {{ $idea->title }}
            </h1>

            <div class="mt-9 max-w-3xl">
                <ol class="grid grid-cols-3 gap-3"
                    aria-label="Progress: {{ $current['label'] }}, step {{ $current['step'] }} of 3">
                    @foreach ($statuses as $key => $status)
                        @php
                            $reached = $status['step'] <= $current['step'];
                            $isCurrent = $key === $currentKey;
                        @endphp
                        <li @if ($isCurrent) aria-current="step" @endif>
                            <div class="h-2 overflow-hidden rounded-full bg-foreground/10">
                                @if ($reached)
                                    <div class="rail-fill h-full w-full rounded-full {{ $current['bar'] }}"
                                         style="--i: {{ $status['step'] - 1 }}"></div>
                                @endif
                            </div>
                            <p class="mt-2.5 flex items-center gap-1.5 text-xs sm:text-sm {{ $isCurrent ? 'font-semibold ' . $current['text'] : ($reached ? 'text-muted-foreground' : 'text-muted-foreground/45') }}">
                                @if ($isCurrent)
                                    <span class="size-1.5 rounded-full {{ $current['dot'] }}" aria-hidden="true"></span>
                                @endif
                                {{ $status['label'] }}
                            </p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </header>

        <div class="mt-12 grid gap-10 lg:grid-cols-[minmax(0,1fr)_22rem] lg:gap-12">
            {{-- Main column --}}
            <div class="min-w-0 space-y-10">
                @if ($idea->image_path)
                    <figure class="surface-card overflow-hidden rounded-3xl">
                        <img src="{{ asset('storage/' . ltrim($idea->image_path, '/')) }}"
                             alt="Image for {{ $idea->title }}"
                             class="aspect-video w-full object-cover">
                    </figure>
                @endif

                {{-- Description --}}
                <section aria-labelledby="notes-heading" class="surface-card rounded-3xl p-6 sm:p-8">
                    <h2 id="notes-heading" class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">Overview</h2>

                    @if (filled($idea->description))
                        <div class="mt-4 max-w-[65ch] whitespace-pre-line text-base leading-8 text-foreground/85 sm:text-[17px]">{{ $idea->description }}</div>
                    @else
                        <p class="mt-4 text-base text-muted-foreground">
                            This idea has no description yet.
                            @if ($isOwner)
                                <a href="{{ route('idea.edit', $idea) }}"
                                   class="font-medium text-primary underline-offset-4 hover:underline">Add one</a>.
                            @endif
                        </p>
                    @endif
                </section>

                {{-- Steps --}}
                @if ($steps->isNotEmpty())
                    <section class="surface-card rounded-3xl p-6 sm:p-8" aria-labelledby="steps-heading">
                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <h2 id="steps-heading" class="text-lg font-semibold tracking-tight text-foreground">Steps</h2>
                                <p class="mt-0.5 text-sm text-muted-foreground">Click a step to toggle completion.</p>
                            </div>

                            <div class="flex items-center gap-3">
                                <span class="text-sm font-medium tabular-nums text-foreground">
                                    {{ $stepsDone }} <span class="text-muted-foreground">of {{ $stepsTotal }}</span>
                                </span>
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold tabular-nums ring-1 {{ $stepsDone === $stepsTotal ? 'bg-emerald-400/10 text-emerald-300 ring-emerald-400/25' : 'bg-foreground/8 text-foreground/80 ring-border' }}">
                                    {{ $stepsPercent }}%
                                </span>
                            </div>
                        </div>

                        <div class="mt-5 h-1.5 w-full overflow-hidden rounded-full bg-foreground/10" role="progressbar" aria-valuenow="{{ $stepsPercent }}" aria-valuemin="0" aria-valuemax="100" aria-label="Step completion">
                            <div class="h-full rounded-full transition-all duration-500 ease-out {{ $stepsDone === $stepsTotal ? 'bg-emerald-400' : $current['bar'] }}"
                                 style="width: {{ $stepsPercent }}%"></div>
                        </div>

                        <ul class="mt-6 space-y-2">
                            @foreach ($steps as $step)
                                <li>
                                    <form method="POST" action="{{ route('step.update', $step) }}">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="group flex w-full items-start gap-3.5 rounded-2xl border px-4 py-3.5 text-left transition-all focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary {{ $step->finished ? 'border-border/50 bg-background/35' : 'border-border bg-background/55 hover:border-border-strong hover:bg-card-elevated/80' }}">
                                            <span @class([
                                                'mt-0.5 flex size-5.5 shrink-0 items-center justify-center rounded-full transition-all',
                                                'bg-emerald-400 text-neutral-950 shadow-sm shadow-emerald-400/30' => $step->finished,
                                                'border border-border-strong text-transparent group-hover:border-primary/70 group-hover:text-primary/60' => ! $step->finished,
                                            ]) aria-hidden="true">
                                                <svg class="size-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor"
                                                     stroke-width="2.75" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="m4.5 10.5 3.5 3.5 7.5-8" />
                                                </svg>
                                            </span>

                                            <span @class([
                                                'text-sm leading-relaxed transition-colors sm:text-[15px]',
                                                'text-muted-foreground line-through decoration-muted-foreground/50' => $step->finished,
                                                'text-foreground/90 group-hover:text-foreground' => ! $step->finished,
                                            ])>
                                                <span class="sr-only">{{ $step->finished ? 'Mark as not finished:' : 'Mark as finished:' }}</span>
                                                {{ $step->description }}
                                            </span>
                                        </button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @elseif ($isOwner)
                    <section class="surface-card rounded-3xl border-dashed border-border-strong p-6 sm:p-8" aria-labelledby="steps-heading">
                        <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                            <div>
                                <h2 id="steps-heading" class="text-base font-semibold text-foreground">No steps yet</h2>
                                <p class="mt-1 text-sm text-muted-foreground">Break this idea into small, actionable milestones.</p>
                            </div>
                            <a href="{{ route('idea.edit', $idea) }}" class="btn btn-outlined btn-sm">
                                Add steps
                            </a>
                        </div>
                    </section>
                @endif
            </div>

            {{-- Sticky Side Rail --}}
            <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
                <section class="surface-card rounded-3xl p-6" aria-labelledby="links-heading">
                    <div class="flex items-center justify-between">
                        <h2 id="links-heading" class="text-sm font-semibold text-foreground">Reference links</h2>
                        @if ($links->isNotEmpty())
                            <span class="rounded-full bg-foreground/8 px-2 py-0.5 text-xs font-medium tabular-nums text-muted-foreground">{{ $links->count() }}</span>
                        @endif
                    </div>

                    @if ($links->isNotEmpty())
                        <ul class="mt-4 space-y-2">
                            @foreach ($links as $link)
                                @php
                                    $host = preg_replace('/^www\./i', '', (string) parse_url($link, PHP_URL_HOST));
                                    $path = rtrim((string) parse_url($link, PHP_URL_PATH), '/');
                                @endphp
                                <li>
                                    <a href="{{ $link }}" target="_blank" rel="noopener noreferrer"
                                       class="group flex items-center gap-3 rounded-xl border border-border bg-background/50 px-3.5 py-2.5 transition-all hover:border-primary/40 hover:bg-card-elevated focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                                        <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-foreground/6 text-muted-foreground transition-colors group-hover:bg-primary/15 group-hover:text-primary">
                                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" />
                                                <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" />
                                            </svg>
                                        </span>
                                        <span class="min-w-0 flex-1">
                                            <span class="block truncate text-sm font-medium text-foreground group-hover:text-primary">{{ $host }}</span>
                                            @if ($path)
                                                <span class="block truncate text-xs text-muted-foreground">{{ $path }}</span>
                                            @endif
                                        </span>
                                        <svg class="size-3.5 shrink-0 text-muted-foreground/60 transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M7 17 17 7M7 7h10v10" />
                                        </svg>
                                        <span class="sr-only">(opens in a new tab)</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mt-3 text-sm text-muted-foreground">No links saved with this idea yet.</p>
                    @endif

                    <dl class="mt-6 space-y-3 border-t border-border/70 pt-5 text-sm">
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-muted-foreground">Status</dt>
                            <dd class="font-medium {{ $current['text'] }}">{{ $current['label'] }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-muted-foreground">Created</dt>
                            <dd class="tabular-nums text-foreground/90">{{ $idea->created_at->format('M j, Y') }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-muted-foreground">Last updated</dt>
                            <dd class="text-foreground/90">{{ $idea->updated_at->diffForHumans() }}</dd>
                        </div>
                    </dl>
                </section>

                @if ($isOwner)
                    <div class="flex gap-2.5">
                        <a href="{{ route('idea.edit', $idea) }}" class="btn btn-lg flex-1">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 20h9" />
                                <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z" />
                            </svg>
                            Edit idea
                        </a>
                        <button type="button"
                                onclick="document.getElementById('delete-idea').showModal()"
                                class="btn btn-danger btn-lg px-4"
                                aria-label="Delete idea">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 6h18" />
                                <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                            </svg>
                        </button>
                    </div>
                @endif
            </aside>
        </div>
    </article>

    {{-- Delete confirmation modal --}}
    @if ($isOwner)
        <dialog id="delete-idea"
                aria-labelledby="delete-idea-title"
                class="m-auto w-[min(92vw,26rem)] rounded-3xl border border-border-strong bg-card p-6 text-foreground shadow-2xl shadow-black/70 backdrop:bg-black/70 backdrop:backdrop-blur-sm">
            <div class="flex items-start gap-4">
                <div class="grid size-11 shrink-0 place-items-center rounded-2xl bg-red-500/15 text-red-400 ring-1 ring-red-500/25">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 6h18" />
                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                    </svg>
                </div>
                <div>
                    <h2 id="delete-idea-title" class="text-lg font-semibold tracking-tight text-foreground">Delete this idea?</h2>
                    <p class="mt-1.5 text-sm leading-relaxed text-muted-foreground">
                        “{{ \Illuminate\Support\Str::limit($idea->title, 70) }}” will be removed permanently. This action can’t be undone.
                    </p>
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-2.5">
                <form method="dialog">
                    <button class="btn btn-outlined">Keep idea</button>
                </form>

                <form method="POST" action="{{ route('idea.destroy', $idea) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn bg-red-500 text-white shadow-red-500/25 hover:bg-red-400">
                        Delete idea
                    </button>
                </form>
            </div>
        </dialog>
    @endif
</x-layout>
