@php
    $user = auth()->user();
    $initials = '';
    if ($user) {
        $initials = collect(explode(' ', trim($user->name)))
            ->filter()
            ->take(2)
            ->map(fn($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');
    }
    $onIdeas = request()->routeIs('idea.index') || request()->routeIs('idea.show') || request()->routeIs('idea.edit');
    $onCreate = request()->routeIs('idea.create');
    $onProfile = request()->routeIs('profile.edit');
@endphp

<header x-data="{ open: false }"
        @keydown.escape.window="open = false"
        class="sticky top-0 z-40 border-b border-border/70 bg-background/80 backdrop-blur-xl supports-[backdrop-filter]:bg-background/70">
    <nav class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-5 sm:px-6 lg:px-8" aria-label="Main">
        {{-- Brand + primary links --}}
        <div class="flex items-center gap-7">
            <a href="{{ auth()->check() ? route('idea.index') : url('/') }}"
               class="inline-flex shrink-0 items-center gap-2 rounded-lg py-1 transition-opacity hover:opacity-85 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-primary">
                <img src="{{ asset('Images/idea_white_no_bg.png') }}" alt="Idea" class="h-7 w-auto">
            </a>

            @auth
                <div class="hidden items-center gap-1 md:flex">
                    <a href="{{ route('idea.index') }}"
                       @if ($onIdeas) aria-current="page" @endif
                       class="rounded-full px-3.5 py-1.5 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary {{ $onIdeas ? 'bg-foreground/10 text-foreground' : 'text-muted-foreground hover:bg-foreground/5 hover:text-foreground' }}">
                        Ideas
                    </a>
                </div>
            @endauth
        </div>

        {{-- Desktop right controls --}}
        <div class="hidden items-center gap-2.5 md:flex">
            @auth
                @if (! $onCreate && Route::has('idea.create'))
                    <a href="{{ route('idea.create') }}" class="btn btn-sm">
                        <svg class="size-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                            <path d="M10 4v12M4 10h12" />
                        </svg>
                        New idea
                    </a>
                @endif

                <span class="mx-1 h-5 w-px bg-border" aria-hidden="true"></span>

                <a href="{{ route('profile.edit') }}"
                   @if ($onProfile) aria-current="page" @endif
                   class="group inline-flex items-center gap-2.5 rounded-full border py-1 pl-1 pr-3 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary {{ $onProfile ? 'border-primary/50 bg-primary/10 text-foreground' : 'border-border bg-card/60 text-foreground/85 hover:border-border-strong hover:bg-card' }}">
                    <span class="grid size-6.5 place-items-center rounded-full bg-primary/15 text-[11px] font-semibold tracking-tight text-primary ring-1 ring-primary/25">
                        {{ $initials ?: 'U' }}
                    </span>
                    <span class="max-w-32 truncate">{{ $user->name }}</span>
                </a>

                <form action="/logout" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                            class="btn btn-ghost btn-sm"
                            title="Log out">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline points="16 17 21 12 16 7" />
                            <line x1="21" x2="9" y1="12" y2="12" />
                        </svg>
                        <span>Log out</span>
                    </button>
                </form>
            @endauth

            @guest
                <a href="/login" class="btn btn-ghost btn-sm text-foreground/85">Log in</a>
                <a href="/register" class="btn btn-sm">Get started</a>
            @endguest
        </div>

        {{-- Mobile menu toggle --}}
        <button type="button"
                @click="open = !open"
                :aria-expanded="open.toString()"
                aria-controls="mobile-nav"
                aria-label="Toggle navigation menu"
                class="inline-flex size-9 items-center justify-center rounded-full border border-border bg-card/60 text-foreground transition-colors hover:border-border-strong hover:bg-card focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary md:hidden">
            <svg x-show="!open" class="size-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="M4 7h16M4 12h16M4 17h16" />
            </svg>
            <svg x-show="open" x-cloak class="size-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="M6 6l12 12M18 6 6 18" />
            </svg>
        </button>
    </nav>

    {{-- Mobile drawer --}}
    <div id="mobile-nav"
         x-show="open"
         x-cloak
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="border-t border-border/70 bg-background/95 px-5 py-4 backdrop-blur-xl md:hidden">
        @auth
            <div class="flex flex-col gap-1.5">
                <div class="mb-2 flex items-center gap-3 rounded-xl border border-border bg-card/70 px-3.5 py-2.5">
                    <span class="grid size-9 shrink-0 place-items-center rounded-full bg-primary/15 text-xs font-semibold text-primary ring-1 ring-primary/25">
                        {{ $initials ?: 'U' }}
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-medium text-foreground">{{ $user->name }}</p>
                        <p class="truncate text-xs text-muted-foreground">{{ $user->email }}</p>
                    </div>
                </div>

                <a href="{{ route('idea.index') }}"
                   class="rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors {{ $onIdeas ? 'bg-foreground/10 text-foreground' : 'text-muted-foreground hover:bg-foreground/5 hover:text-foreground' }}">
                    Ideas
                </a>
                <a href="{{ route('profile.edit') }}"
                   class="rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors {{ $onProfile ? 'bg-foreground/10 text-foreground' : 'text-muted-foreground hover:bg-foreground/5 hover:text-foreground' }}">
                    Profile settings
                </a>

                @if (Route::has('idea.create'))
                    <a href="{{ route('idea.create') }}" class="btn mt-2 w-full">
                        <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                            <path d="M10 4v12M4 10h12" />
                        </svg>
                        New idea
                    </a>
                @endif

                <form action="/logout" method="POST" class="mt-1">
                    @csrf
                    <button type="submit" class="btn btn-outlined w-full">
                        Log out
                    </button>
                </form>
            </div>
        @endauth

        @guest
            <div class="flex flex-col gap-2">
                <a href="/login" class="btn btn-outlined w-full">Log in</a>
                <a href="/register" class="btn w-full">Get started</a>
            </div>
        @endguest
    </div>
</header>
