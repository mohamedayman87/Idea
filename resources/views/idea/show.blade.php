@php
    // ---- Status: works with a plain string or a backed enum -------------------------
    $statusValue = $idea->status instanceof \BackedEnum ? $idea->status->value : (string) $idea->status;
    $statusKey = str_replace('-', '_', strtolower($statusValue));

    // Full class names live here so Tailwind can see them.
    $statuses = [
        'pending' => ['label' => 'Pending', 'step' => 1, 'bar' => 'bg-amber-400', 'text' => 'text-amber-400'],
        'in_progress' => ['label' => 'In progress', 'step' => 2, 'bar' => 'bg-sky-400', 'text' => 'text-sky-400'],
        'finished' => ['label' => 'Finished', 'step' => 3, 'bar' => 'bg-emerald-400', 'text' => 'text-emerald-400'],
    ];
    $currentKey = array_key_exists($statusKey, $statuses) ? $statusKey : 'pending';
    $current = $statuses[$currentKey];

    // ---- Links: works whether the column is cast to array or still a JSON string ----
    $links = $idea->links;
    if (is_string($links)) {
        $links = json_decode($links, true);
    }
    $links = collect($links ?? [])
        ->filter(fn($link) => is_string($link) && filter_var($link, FILTER_VALIDATE_URL))
        ->values();

    // ---- Steps: the hasMany relationship (steps.description, steps.finished) -------
    $steps = $idea->step;
    $stepsDone = $steps->where('finished', true)->count();

    $isOwner = auth()->id() === $idea->user_id;
@endphp

<x-layout>
    <style>
        @keyframes rail-fill {
            from {
                transform: scaleX(0);
            }

            to {
                transform: scaleX(1);
            }
        }

        .rail-fill {
            transform-origin: left center;
            animation: rail-fill 700ms cubic-bezier(.2, .7, .2, 1) both;
            animation-delay: calc(var(--i) * 160ms + 150ms);
        }

        @media (prefers-reduced-motion: reduce) {
            .rail-fill {
                animation: none;
            }
        }
    </style>

    <article class="py-10 md:py-14">
        {{-- Back --}}
        <a href="{{ url('/ideas') }}"
            class="-ml-1 inline-flex items-center gap-1.5 rounded-md px-1 py-1 text-sm text-white/55 transition-colors hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
            <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12.5 4.5 7 10l5.5 5.5" />
            </svg>
            Back to ideas
        </a>

        {{-- Header: title + the progress rail --}}
        <header class="mt-8 md:mt-10">
            <h1
                class="max-w-4xl text-balance text-4xl font-semibold leading-[1.08] tracking-tight text-white sm:text-5xl md:text-6xl">
                {{ $idea->title }}
            </h1>

            <p class="mt-5 text-white/50" title="{{ $idea->created_at->format('F j, Y \a\t g:i A') }}">
                Added {{ $idea->created_at->diffForHumans() }}
            </p>

            <div class="mt-10 max-w-3xl md:mt-12">
                <ol class="grid grid-cols-3 gap-3"
                    aria-label="Progress: {{ $current['label'] }}, step {{ $current['step'] }} of 3">
                    @foreach ($statuses as $key => $status)
                        @php
                            $reached = $status['step'] <= $current['step'];
                            $isCurrent = $key === $currentKey;
                        @endphp
                        <li @if ($isCurrent) aria-current="step" @endif>
                            <div class="h-2.5 overflow-hidden rounded-full bg-white/10">
                                @if ($reached)
                                    <div class="rail-fill h-full w-full rounded-full {{ $current['bar'] }}"
                                        style="--i: {{ $status['step'] - 1 }}"></div>
                                @endif
                            </div>
                            <p
                                class="mt-3 text-sm {{ $isCurrent ? 'font-semibold ' . $current['text'] : ($reached ? 'text-white/55' : 'text-white/30') }}">
                                {{ $status['label'] }}
                            </p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </header>

        <div class="mt-14 grid gap-14 lg:grid-cols-[minmax(0,1fr)_21rem] lg:gap-16">
            {{-- Main column --}}
            <div class="min-w-0">
                @if (filled($idea->description))
                    <div class="max-w-[62ch] whitespace-pre-line text-lg leading-8 text-white/75">{{ $idea->description }}
                    </div>
                @else
                    <p class="max-w-[62ch] text-lg leading-8 text-white/45">
                        This idea has no description yet.
                        @if ($isOwner)
                            <a href="{{ url('/ideas/' . $idea->id . '/edit') }}"
                                class="text-white underline underline-offset-4 hover:no-underline">Add one</a>.
                        @endif
                    </p>
                @endif

                {{-- Steps --}}
                @if ($steps->isNotEmpty())
                    <section class="mt-12 max-w-[62ch]" aria-labelledby="steps-heading">
                        <div class="flex items-baseline justify-between gap-4">
                            <h2 id="steps-heading" class="text-xl font-semibold tracking-tight text-white">Steps</h2>
                            <p class="text-sm text-white/50">{{ $stepsDone }} of {{ $steps->count() }} done</p>
                        </div>

                        <ul class="mt-4 divide-y divide-white/10 border-y border-white/10">
                            @foreach ($steps as $step)
                                <li>
                                    <form method="POST" action="{{ route('step.update', $step) }}">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="group flex w-full cursor-pointer items-start gap-4 rounded-lg py-4 text-left focus-visible:outline-2 focus-visible:outline-white/60">
                                            <span @class(['mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-full transition-colors', 'text-black ' . $current['bar'] => $step->finished, 'border border-white/25 text-transparent group-hover:border-white/60 group-hover:text-white/40 group-focus-visible:text-white/40' => !$step->finished,]) aria-hidden="true">
                                                <svg class="size-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor"
                                                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="m4.5 10.5 3.5 3.5 7.5-8" />
                                                </svg>
                                            </span>

                                            <span @class(['text-lg leading-7 transition-colors', 'text-white/40 line-through decoration-white/25' => $step->finished, 'text-white/85 group-hover:text-white' => !$step->finished,])>
                                                <span
                                                    class="sr-only">{{ $step->finished ? 'Mark as not finished:' : 'Mark as finished:' }}</span>
                                                {{ $step->description }}
                                            </span>
                                        </button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @elseif ($isOwner)
                    <section class="mt-12 max-w-[62ch]" aria-labelledby="steps-heading">
                        <h2 id="steps-heading" class="text-xl font-semibold tracking-tight text-white">Steps</h2>
                        <p class="mt-2 text-white/50">
                            No steps yet.
                            <a href="{{ url('/ideas/' . $idea->id . '/edit') }}"
                                class="text-white underline underline-offset-4 hover:no-underline">Break this idea down</a>.
                        </p>
                    </section>
                @endif

                @if ($idea->image_path)
                    <figure class="mt-12 overflow-hidden rounded-2xl border border-white/10">
                        <img src="{{ asset('storage/' . $idea->image_path) }}" alt="Image for {{ $idea->title }}"
                            class="aspect-video w-full object-cover">
                    </figure>
                @endif
            </div>

            {{-- Side rail --}}
            <aside class="lg:sticky lg:top-8 lg:self-start">
                <section class="rounded-2xl border border-white/10 p-6" aria-labelledby="links-heading">
                    <h2 id="links-heading" class="text-base font-semibold text-white">Links</h2>

                    @if ($links->isNotEmpty())
                        <ul class="mt-3 space-y-1">
                            @foreach ($links as $link)
                                @php
                                    $host = preg_replace('/^www\./', '', (string) parse_url($link, PHP_URL_HOST));
                                    $path = rtrim((string) parse_url($link, PHP_URL_PATH), '/');
                                @endphp
                                <li>
                                    <a href="{{ $link }}" target="_blank" rel="noopener noreferrer"
                                        class="-mx-3 block rounded-lg px-3 py-2.5 transition-colors hover:bg-white/5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                                        <span class="block truncate font-medium text-green-400">{{ $host }}</span>
                                        @if ($path)
                                            {{-- <span class="block truncate text-sm text-white/45">{{ $path }}</span> --}}
                                        @endif
                                        <span class="sr-only">(opens in a new tab)</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mt-3 text-white/50">No links saved with this idea.</p>
                    @endif

                    <dl class="mt-6 space-y-3 border-t border-white/10 pt-5 text-sm">
                        <div class="flex justify-between gap-4">
                            <dt class="text-white/50">Created</dt>
                            <dd class="text-white/85">{{ $idea->created_at->format('M j, Y') }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-white/50">Last updated</dt>
                            <dd class="text-white/85">{{ $idea->updated_at->diffForHumans() }}</dd>
                        </div>
                    </dl>
                </section>

                @if ($isOwner)
                    <div class="mt-4 flex gap-3">
                        <a href="{{ url('/ideas/' . $idea->id . '/edit') }}"
                            class="inline-flex flex-1 items-center justify-center rounded-full bg-white px-5 py-3 text-sm font-semibold text-black transition-colors hover:bg-white/85 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                            Edit idea
                        </a>
                        <button type="button" onclick="document.getElementById('delete-idea').showModal()"
                            class="inline-flex items-center justify-center rounded-full border border-white/15 px-5 py-3 text-sm font-semibold text-red-400 transition-colors hover:border-red-400/40 hover:bg-red-400/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-400">
                            Delete
                        </button>
                    </div>
                @endif
            </aside>
        </div>
    </article>

    {{-- Delete confirmation --}}
    @if ($isOwner)
        <dialog id="delete-idea"
            class="m-auto w-[min(92vw,26rem)] rounded-2xl border border-white/10 bg-zinc-950 p-6 text-white backdrop:bg-black/70">
            <h2 class="text-xl font-semibold tracking-tight">Delete this idea?</h2>
            <p class="mt-2 text-white/60">
                “{{ \Illuminate\Support\Str::limit($idea->title, 70) }}” will be removed for good. This can’t be undone.
            </p>

            <div class="mt-6 flex justify-end gap-3">
                <form method="dialog">
                    <button
                        class="rounded-full border border-white/15 px-5 py-2.5 text-sm font-semibold hover:bg-white/5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                        Keep idea
                    </button>
                </form>

                <form method="POST" action="{{ url('/ideas/' . $idea->id) }}">
                    @csrf
                    @method('DELETE')
                    <button
                        class="rounded-full bg-red-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-red-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-300">
                        Delete idea
                    </button>
                </form>
            </div>
        </dialog>
    @endif
</x-layout>