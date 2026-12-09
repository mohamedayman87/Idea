@php
    $current = (string) ($status ?? '');

    $filters = [
        ''            => ['label' => 'All',         'dot' => 'bg-foreground/40'],
        'pending'     => ['label' => 'Pending',     'dot' => 'bg-amber-500'],
        'in_progress' => ['label' => 'In progress', 'dot' => 'bg-sky-500'],
        'finished'    => ['label' => 'Finished',    'dot' => 'bg-emerald-500'],
    ];

    $currentLabel = strtolower($filters[$current]['label'] ?? 'all');
    $count = $ideas->count();
@endphp

<x-layout>
    <div>
        <header class="flex flex-col gap-6 py-10 md:flex-row md:items-end md:justify-between md:py-14">
            <div>
                <h1 class="text-4xl font-semibold tracking-tight md:text-5xl">Ideas</h1>
                <p class="mt-3 max-w-prose text-base text-muted-foreground">
                    Capture your thoughts. Make a plan.
                </p>
            </div>

            @if (Route::has('idea.create'))
                <a href="{{ route('idea.create') }}"
                   class="inline-flex w-fit items-center rounded-full bg-foreground px-5 py-2.5 text-sm font-medium text-background transition hover:opacity-85 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-foreground">
                    New idea
                </a>
            @endif
        </header>

        <section aria-labelledby="filter-heading">
            <h2 id="filter-heading" class="sr-only">Filter ideas by status</h2>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <nav class="-mx-1 overflow-x-auto px-1 pb-1 sm:overflow-visible sm:pb-0" aria-label="Idea status">
                    <ul class="inline-flex gap-1 rounded-full border border-foreground/10 p-1">
                        @foreach ($filters as $key => $filter)
                            @php $active = (string) $current === (string) $key; @endphp
                            <li>
                                <a href="{{ $key === '' ? '/ideas' : '/ideas?status=' . $key }}"
                                   @if ($active) aria-current="page" @endif
                                   class="flex items-center gap-2 whitespace-nowrap rounded-full px-4 py-1.5 text-sm font-medium transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-foreground
                                          {{ $active
                                              ? 'bg-foreground text-background'
                                              : 'text-muted-foreground hover:bg-foreground/5 hover:text-foreground' }}">
                                    <span class="size-2 shrink-0 rounded-full {{ $filter['dot'] }}" aria-hidden="true"></span>
                                    {{ $filter['label'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </nav>

                <p class="text-sm text-muted-foreground" aria-live="polite">
                    {{ $count }} {{ Str::plural('idea', $count) }}
                    @if ($current !== '')
                        marked {{ $currentLabel }}
                    @endif
                </p>
            </div>
        </section>

        <div class="mt-8">
            @if ($ideas->isEmpty())
                <div class="rounded-2xl border border-dashed border-foreground/20 px-6 py-20 text-center">
                    @if ($current === '')
                        <p class="text-lg font-medium">No ideas yet</p>
                        <p class="mx-auto mt-2 max-w-sm text-sm text-muted-foreground">
                            Write down the first thing on your mind. You can turn it into a plan later.
                        </p>
                        @if (Route::has('idea.create'))
                            <a href="{{ route('idea.create') }}"
                               class="mt-6 inline-flex items-center rounded-full bg-foreground px-5 py-2.5 text-sm font-medium text-background transition hover:opacity-85 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-foreground">
                                Add your first idea
                            </a>
                        @endif
                    @else
                        <p class="text-lg font-medium">Nothing is {{ $currentLabel }}</p>
                        <p class="mx-auto mt-2 max-w-sm text-sm text-muted-foreground">
                            No ideas have this status right now.
                        </p>
                        <a href="/ideas"
                           class="mt-6 inline-flex items-center rounded-full border border-foreground/20 px-5 py-2.5 text-sm font-medium transition hover:bg-foreground/5 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-foreground">
                            Show all ideas
                        </a>
                    @endif
                </div>
            @else
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($ideas as $idea)
                        <x-card :idea="$idea" :href="Route::has('idea.show') ? route('idea.show', $idea) : null" />
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-layout>