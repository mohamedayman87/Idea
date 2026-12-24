@php
    $current = (string) ($status ?? '');

    $filters = [
        ''            => ['label' => 'All',         'dot' => 'bg-foreground/45'],
        'pending'     => ['label' => 'Pending',     'dot' => 'bg-amber-400'],
        'in_progress' => ['label' => 'In progress', 'dot' => 'bg-sky-400'],
        'finished'    => ['label' => 'Finished',    'dot' => 'bg-emerald-400'],
    ];

    $currentLabel = strtolower($filters[$current]['label'] ?? 'all');
    $count = $ideas->count();
@endphp

<x-layout title="Ideas">
    <div x-data="{
            query: '',
            total: {{ $count }},
            visibleCount() {
                const q = this.query.trim().toLowerCase();
                if (!q) return this.total;
                const cards = this.$refs.grid ? this.$refs.grid.querySelectorAll('[data-idea-card]') : [];
                let n = 0;
                cards.forEach(el => {
                    if (el.dataset.search.includes(q)) n++;
                });
                return n;
            },
            matches(text) {
                const q = this.query.trim().toLowerCase();
                return !q || text.includes(q);
            }
        }"
         class="py-10 md:py-14">

        {{-- Hero Header --}}
        <header class="animate-fade-up flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="inline-flex items-center gap-2 rounded-full border border-border bg-card/60 px-3 py-1 text-xs font-medium text-muted-foreground">
                    <span class="size-1.5 rounded-full bg-primary" aria-hidden="true"></span>
                    Your workspace
                </p>
                <h1 class="mt-4 text-4xl font-semibold tracking-tight text-foreground md:text-5xl">Ideas</h1>
                <p class="mt-2.5 max-w-prose text-base text-muted-foreground">
                    Capture your thoughts. Make a plan.
                </p>
            </div>

            @if (Route::has('idea.create'))
                <a href="{{ route('idea.create') }}" class="btn btn-lg w-fit">
                    <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                        <path d="M10 4v12M4 10h12" />
                    </svg>
                    New idea
                </a>
            @endif
        </header>

        {{-- Toolbar: Status Filter + Quick Search + Count --}}
        <section aria-labelledby="filter-heading" class="mt-9">
            <h2 id="filter-heading" class="sr-only">Filter ideas by status</h2>

            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <nav class="-mx-1 overflow-x-auto px-1 pb-1 lg:overflow-visible lg:pb-0" aria-label="Idea status">
                    <ul class="inline-flex items-center gap-1 rounded-full border border-border bg-card/70 p-1 backdrop-blur-sm">
                        @foreach ($filters as $key => $filter)
                            @php $active = (string) $current === (string) $key; @endphp
                            <li>
                                <a href="{{ $key === '' ? '/ideas' : '/ideas?status=' . $key }}"
                                   @if ($active) aria-current="page" @endif
                                   class="flex items-center gap-2 whitespace-nowrap rounded-full px-4 py-1.5 text-sm font-medium transition-all focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary
                                          {{ $active
                                              ? 'bg-primary text-primary-foreground shadow-sm shadow-primary/30'
                                              : 'text-muted-foreground hover:bg-foreground/6 hover:text-foreground' }}">
                                    <span class="size-2 shrink-0 rounded-full {{ $active && $key === '' ? 'bg-primary-foreground/60' : $filter['dot'] }}" aria-hidden="true"></span>
                                    {{ $filter['label'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </nav>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between lg:justify-end">
                    @if ($ideas->isNotEmpty())
                        <div class="relative w-full sm:w-64">
                            <svg class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="8" />
                                <path d="m21 21-4.3-4.3" />
                            </svg>
                            <input type="search"
                                   x-model="query"
                                   placeholder="Search ideas…"
                                   aria-label="Search ideas"
                                   class="input h-9.5 rounded-full pl-9 pr-8 text-sm">
                            <button type="button"
                                    x-show="query.length > 0"
                                    x-cloak
                                    @click="query = ''"
                                    aria-label="Clear search"
                                    class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded-full p-1 text-muted-foreground transition-colors hover:bg-foreground/10 hover:text-foreground">
                                <svg class="size-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                    <path d="M5 5l10 10M15 5 5 15" />
                                </svg>
                            </button>
                        </div>
                    @endif

                    <p class="shrink-0 text-sm tabular-nums text-muted-foreground" aria-live="polite">
                        {{ $count }} {{ Str::plural('idea', $count) }}
                        @if ($current !== '')
                            marked {{ $currentLabel }}
                        @endif
                    </p>
                </div>
            </div>
        </section>

        {{-- Ideas Grid / Empty States --}}
        <div class="mt-8">
            @if ($ideas->isEmpty())
                <div class="surface-card animate-fade-up rounded-3xl border-dashed border-border-strong px-6 py-20 text-center">
                    <div class="mx-auto grid size-14 place-items-center rounded-2xl border border-primary/25 bg-primary/10 text-primary">
                        @if ($current === '')
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5" />
                                <path d="M9 18h6" />
                                <path d="M10 22h4" />
                            </svg>
                        @else
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="8" />
                                <path d="m21 21-4.3-4.3" />
                            </svg>
                        @endif
                    </div>

                    @if ($current === '')
                        <h2 class="mt-5 text-xl font-semibold tracking-tight text-foreground">No ideas yet</h2>
                        <p class="mx-auto mt-2 max-w-sm text-sm leading-relaxed text-muted-foreground">
                            Write down the first thing on your mind. You can add links, cover images, and break it into steps later.
                        </p>
                        @if (Route::has('idea.create'))
                            <a href="{{ route('idea.create') }}" class="btn btn-lg mt-7">
                                <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                                    <path d="M10 4v12M4 10h12" />
                                </svg>
                                Add your first idea
                            </a>
                        @endif
                    @else
                        <h2 class="mt-5 text-xl font-semibold tracking-tight text-foreground">Nothing is {{ $currentLabel }}</h2>
                        <p class="mx-auto mt-2 max-w-sm text-sm leading-relaxed text-muted-foreground">
                            No ideas have this status right now. Try switching filters or create a new one.
                        </p>
                        <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                            <a href="/ideas" class="btn btn-outlined btn-lg">Show all ideas</a>
                            @if (Route::has('idea.create'))
                                <a href="{{ route('idea.create') }}" class="btn btn-lg">New idea</a>
                            @endif
                        </div>
                    @endif
                </div>
            @else
                <div x-ref="grid" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($ideas as $idea)
                        @php
                            $searchBlob = strtolower(trim($idea->title . ' ' . ($idea->description ?? '')));
                        @endphp
                        <div data-idea-card
                             data-search="{{ $searchBlob }}"
                             x-show="matches($el.dataset.search)"
                             class="animate-fade-up flex flex-col"
                             style="animation-delay: {{ min($loop->index * 45, 360) }}ms">
                            <x-card :idea="$idea" :href="Route::has('idea.show') ? route('idea.show', $idea) : null" class="flex-1" />
                        </div>
                    @endforeach
                </div>

                {{-- Client-side no search match state --}}
                <div x-show="query.trim().length > 0 && visibleCount() === 0"
                     x-cloak
                     class="surface-card mt-6 rounded-3xl border-dashed border-border-strong px-6 py-16 text-center">
                    <p class="text-lg font-semibold text-foreground">No matching ideas</p>
                    <p class="mx-auto mt-1.5 max-w-sm text-sm text-muted-foreground">
                        Nothing matched “<span x-text="query" class="text-foreground"></span>”.
                    </p>
                    <button type="button" @click="query = ''" class="btn btn-outlined mt-5">
                        Clear search
                    </button>
                </div>
            @endif
        </div>
    </div>
</x-layout>
