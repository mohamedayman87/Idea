@php
    $storedLinks = $idea->links;
    for ($i = 0; $i < 2 && is_string($storedLinks); $i++) {
        $storedLinks = json_decode($storedLinks, true);
    }
    $storedLinks = collect(is_array($storedLinks) ? $storedLinks : [])
        ->filter(fn($url) => is_string($url))
        ->values()
        ->all();

    $linkRows = array_values((array) old('links', $storedLinks));
    if (empty($linkRows)) {
        $linkRows = [''];
    }

    $hasSteps = method_exists($idea, 'step');
    $stepRows = [];
    if ($hasSteps) {
        $stepRows = array_values((array) old('steps', $idea->step->map(fn($step) => [
            'id'          => $step->id,
            'description' => $step->description,
            'finished'    => (bool) $step->finished,
        ])->all()));
    }

    $statuses = [
        'pending'     => ['label' => 'Pending',     'hint' => 'Not started yet', 'filled' => 1, 'bar' => 'bg-amber-400',   'ring' => 'peer-checked:border-amber-400/50 peer-checked:bg-amber-400/8',   'text' => 'peer-checked:text-amber-300'],
        'in_progress' => ['label' => 'In progress', 'hint' => 'Working on it',   'filled' => 2, 'bar' => 'bg-sky-400',     'ring' => 'peer-checked:border-sky-400/50 peer-checked:bg-sky-400/8',       'text' => 'peer-checked:text-sky-300'],
        'finished'    => ['label' => 'Finished',    'hint' => 'All done',        'filled' => 3, 'bar' => 'bg-emerald-400', 'ring' => 'peer-checked:border-emerald-400/50 peer-checked:bg-emerald-400/8', 'text' => 'peer-checked:text-emerald-300'],
    ];

    $currentStatus = old(
        'status',
        $idea->status instanceof \BackedEnum ? $idea->status->value : $idea->status->label()
    );

    $errorText = 'mt-1.5 text-xs font-medium text-red-400';
    $backUrl = Route::has('idea.show') ? route('idea.show', $idea) : '/ideas';
    $iconBtn = 'grid size-8.5 shrink-0 place-items-center rounded-lg text-muted-foreground transition-colors hover:bg-foreground/10 hover:text-foreground focus-visible:outline-2 focus-visible:outline-primary disabled:pointer-events-none disabled:opacity-25';
@endphp

<x-layout :title="'Edit: ' . $idea->title">
    <div class="py-10 md:py-14">
        <x-back :href="$backUrl" label="Back to idea" />

        <header class="animate-fade-up mt-6">
            <h1 class="text-3xl font-semibold tracking-tight text-foreground sm:text-4xl">Edit idea</h1>
            <p class="mt-2 max-w-prose text-sm text-muted-foreground sm:text-base">
                Refine the thought, organize steps, update links, and move it forward.
            </p>
        </header>

        <div class="mt-8 grid gap-8 lg:grid-cols-[minmax(0,1fr)_18rem] lg:gap-10">
            <form id="edit-idea-form" method="POST" action="{{ route('idea.update', $idea) }}" enctype="multipart/form-data" class="space-y-6" novalidate>
                @csrf
                @method('PATCH')

                {{-- Title & Description Card --}}
                <section class="surface-card space-y-6 rounded-3xl p-6 sm:p-8">
                    <div>
                        <label for="title" class="label">Title</label>
                        <input id="title" name="title" type="text" required maxlength="255"
                               value="{{ old('title', $idea->title) }}"
                               placeholder="What's the idea?"
                               @if ($errors->has('title')) aria-invalid="true" aria-describedby="title-error" @endif
                               class="input text-base font-medium">
                        @error('title')
                            <p id="title-error" class="{{ $errorText }}">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="description" class="label">Description</label>
                        <p id="description-hint" class="mb-2 text-xs text-muted-foreground">
                            Why it matters, what it could become, anything you don't want to forget.
                        </p>
                        <textarea id="description" name="description" rows="6"
                                  aria-describedby="description-hint{{ $errors->has('description') ? ' description-error' : '' }}"
                                  @if ($errors->has('description')) aria-invalid="true" @endif
                                  class="textarea">{{ old('description', $idea->description) }}</textarea>
                        @error('description')
                            <p id="description-error" class="{{ $errorText }}">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                {{-- Status Card --}}
                <fieldset class="surface-card rounded-3xl p-6 sm:p-8">
                    <legend class="text-base font-semibold text-foreground">Status</legend>
                    <div class="mt-4 grid gap-3 sm:grid-cols-3">
                        @foreach ($statuses as $value => $status)
                            <label class="relative block cursor-pointer">
                                <input type="radio" name="status" value="{{ $value }}" class="peer sr-only"
                                       @checked($currentStatus === $value)>
                                <div class="flex h-full flex-col gap-3 rounded-2xl border border-border bg-background/50 p-4 transition-all hover:border-border-strong peer-focus-visible:ring-2 peer-focus-visible:ring-primary/60 {{ $status['ring'] }}">
                                    <span class="flex w-14 gap-1" aria-hidden="true">
                                        @foreach ($statuses as $stage)
                                            <span @class([
                                                'h-1.5 flex-1 rounded-full',
                                                $status['bar'] => $stage['filled'] <= $status['filled'],
                                                'bg-foreground/12' => $stage['filled'] > $status['filled'],
                                            ])></span>
                                        @endforeach
                                    </span>
                                    <span>
                                        <span class="block text-sm font-semibold text-foreground/80 transition-colors {{ $status['text'] }}">{{ $status['label'] }}</span>
                                        <span class="mt-0.5 block text-xs text-muted-foreground">{{ $status['hint'] }}</span>
                                    </span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                    @error('status')
                        <p class="{{ $errorText }}">{{ $message }}</p>
                    @enderror
                </fieldset>

                {{-- Steps Card --}}
                @if ($hasSteps)
                    <fieldset class="surface-card rounded-3xl p-6 sm:p-8">
                        <legend class="text-base font-semibold text-foreground">Steps</legend>
                        <p class="mt-1 text-sm text-muted-foreground">Break the idea into small actions. Reorder or check them off as you go.</p>

                        <p id="steps-empty" class="mt-4 rounded-2xl border border-dashed border-border-strong bg-background/40 px-4 py-7 text-center text-sm text-muted-foreground {{ count($stepRows) ? 'hidden' : '' }}">
                            No steps yet. Add the first thing you'd do.
                        </p>

                        <ol id="step-list" class="mt-4 space-y-2.5">
                            @foreach ($stepRows as $i => $step)
                                <li class="step-row">
                                    <div class="flex items-center gap-2 rounded-2xl border border-border bg-background/55 py-1.5 pl-3.5 pr-1.5 transition-colors focus-within:border-primary/70 focus-within:bg-card">
                                        <input type="hidden" name="steps[{{ $i }}][id]" value="{{ $step['id'] ?? '' }}">
                                        <input type="hidden" name="steps[{{ $i }}][finished]" value="0">
                                        <input type="checkbox" name="steps[{{ $i }}][finished]" value="1"
                                               @checked(! empty($step['finished']))
                                               aria-label="Step {{ $i + 1 }} finished"
                                               class="peer size-4.5 shrink-0 cursor-pointer rounded accent-primary">
                                        <input type="text" name="steps[{{ $i }}][description]" value="{{ $step['description'] ?? '' }}"
                                               maxlength="255" placeholder="Describe the step"
                                               aria-label="Step {{ $i + 1 }}"
                                               @if ($errors->has("steps.$i.description")) aria-invalid="true" @endif
                                               class="min-w-0 flex-1 bg-transparent px-1 py-1.5 text-sm text-foreground placeholder:text-muted-foreground/60 focus:outline-none peer-checked:text-muted-foreground peer-checked:line-through">
                                        <button type="button" data-move="up" class="{{ $iconBtn }}">
                                            <span class="sr-only">Move step up</span>
                                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m18 15-6-6-6 6" /></svg>
                                        </button>
                                        <button type="button" data-move="down" class="{{ $iconBtn }}">
                                            <span class="sr-only">Move step down</span>
                                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg>
                                        </button>
                                        <button type="button" data-remove-step class="{{ $iconBtn }} hover:bg-red-500/15 hover:text-red-400">
                                            <span class="sr-only">Remove step</span>
                                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12" /></svg>
                                        </button>
                                    </div>
                                    @error("steps.$i.description")
                                        <p class="{{ $errorText }}">{{ $message }}</p>
                                    @enderror
                                </li>
                            @endforeach
                        </ol>

                        <button type="button" id="add-step" class="btn btn-outlined btn-sm mt-4">
                            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
                            Add step
                        </button>

                        <template id="step-template">
                            <li class="step-row">
                                <div class="flex items-center gap-2 rounded-2xl border border-border bg-background/55 py-1.5 pl-3.5 pr-1.5 transition-colors focus-within:border-primary/70 focus-within:bg-card">
                                    <input type="hidden" name="steps[__INDEX__][id]" value="">
                                    <input type="hidden" name="steps[__INDEX__][finished]" value="0">
                                    <input type="checkbox" name="steps[__INDEX__][finished]" value="1"
                                           class="peer size-4.5 shrink-0 cursor-pointer rounded accent-primary">
                                    <input type="text" name="steps[__INDEX__][description]" maxlength="255" placeholder="Describe the step"
                                           class="min-w-0 flex-1 bg-transparent px-1 py-1.5 text-sm text-foreground placeholder:text-muted-foreground/60 focus:outline-none peer-checked:text-muted-foreground peer-checked:line-through">
                                    <button type="button" data-move="up" class="{{ $iconBtn }}">
                                        <span class="sr-only">Move step up</span>
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m18 15-6-6-6 6" /></svg>
                                    </button>
                                    <button type="button" data-move="down" class="{{ $iconBtn }}">
                                        <span class="sr-only">Move step down</span>
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg>
                                    </button>
                                    <button type="button" data-remove-step class="{{ $iconBtn }} hover:bg-red-500/15 hover:text-red-400">
                                        <span class="sr-only">Remove step</span>
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12" /></svg>
                                    </button>
                                </div>
                            </li>
                        </template>
                    </fieldset>
                @endif

                {{-- Links Card --}}
                <fieldset class="surface-card rounded-3xl p-6 sm:p-8">
                    <legend class="text-base font-semibold text-foreground">Links</legend>
                    <p class="mt-1 text-sm text-muted-foreground">References, inspiration, or anything related. Only http and https links work.</p>

                    <ul id="link-list" class="mt-4 space-y-2.5">
                        @foreach ($linkRows as $i => $url)
                            <li class="link-row">
                                <div class="flex items-center gap-2">
                                    <input type="url" name="links[]" value="{{ $url }}" inputmode="url"
                                           placeholder="https://example.com"
                                           aria-label="Link {{ $i + 1 }}"
                                           @if ($errors->has("links.$i")) aria-invalid="true" @endif
                                           class="input">
                                    <button type="button" data-remove
                                            class="grid size-11 shrink-0 place-items-center rounded-xl border border-border bg-background/50 text-muted-foreground transition-colors hover:border-red-500/40 hover:bg-red-500/10 hover:text-red-400 focus-visible:outline-2 focus-visible:outline-primary">
                                        <span class="sr-only">Remove link</span>
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M18 6 6 18M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                                @error("links.$i")
                                    <p class="{{ $errorText }}">{{ $message }}</p>
                                @enderror
                            </li>
                        @endforeach
                    </ul>

                    <button type="button" id="add-link" class="btn btn-outlined btn-sm mt-4">
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        Add link
                    </button>

                    <template id="link-template">
                        <li class="link-row">
                            <div class="flex items-center gap-2">
                                <input type="url" name="links[]" inputmode="url" placeholder="https://example.com" class="input">
                                <button type="button" data-remove
                                        class="grid size-11 shrink-0 place-items-center rounded-xl border border-border bg-background/50 text-muted-foreground transition-colors hover:border-red-500/40 hover:bg-red-500/10 hover:text-red-400 focus-visible:outline-2 focus-visible:outline-primary">
                                    <span class="sr-only">Remove link</span>
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M18 6 6 18M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </li>
                    </template>
                </fieldset>

                {{-- Cover Image Card --}}
                <fieldset class="surface-card rounded-3xl p-6 sm:p-8">
                    <legend class="text-base font-semibold text-foreground">Cover image</legend>
                    <p id="image-hint" class="mt-1 text-sm text-muted-foreground">
                        PNG, JPEG, or WebP up to 5 MB. Leave empty to keep the current image.
                    </p>

                    @if ($idea->image_path)
                        <figure class="mt-4 overflow-hidden rounded-2xl border border-border bg-background/60">
                            <img src="{{ asset('storage/' . ltrim($idea->image_path, '/')) }}"
                                 alt="Current image for {{ $idea->title }}"
                                 class="aspect-video w-full object-cover">
                            <figcaption class="flex flex-wrap items-center justify-between gap-4 border-t border-border/70 px-4 py-3 text-sm">
                                <span class="text-muted-foreground">Current image</span>
                                <label class="mb-0 inline-flex cursor-pointer items-center gap-2 font-medium text-red-400">
                                    <input type="checkbox" name="remove_image" value="1"
                                           @checked(old('remove_image'))
                                           class="size-4 cursor-pointer rounded accent-red-500">
                                    <span>Remove image</span>
                                </label>
                            </figcaption>
                        </figure>
                    @endif

                    <div class="mt-4">
                        <label for="image"
                               class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-2xl border border-dashed bg-background/45 px-6 py-8 text-center transition-colors hover:border-primary/50 hover:bg-primary/5 focus-within:ring-2 focus-within:ring-primary {{ $errors->has('image') ? 'border-red-500' : 'border-border-strong' }}">
                            <input id="image" type="file" name="image"
                                   accept="image/png,image/jpeg,image/webp"
                                   aria-describedby="image-hint{{ $errors->has('image') ? ' image-error' : '' }}"
                                   @if ($errors->has('image')) aria-invalid="true" @endif
                                   class="sr-only">
                            <span class="grid size-11 place-items-center rounded-2xl bg-foreground/6 text-muted-foreground">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
                                    <circle cx="8.5" cy="8.5" r="1.5" />
                                    <path d="m21 15-5-5L5 21" />
                                </svg>
                            </span>
                            <span class="text-sm font-medium text-foreground">
                                {{ $idea->image_path ? 'Choose a new image to replace it' : 'Choose an image' }}
                            </span>
                            <span class="text-xs text-muted-foreground">PNG, JPG, or WebP</span>
                        </label>

                        <figure id="image-preview" class="mt-4 hidden overflow-hidden rounded-2xl border border-border bg-background/60">
                            <img id="image-preview-img" src="" alt="Preview of the selected image" class="aspect-video w-full object-cover">
                            <figcaption class="flex items-center justify-between gap-4 border-t border-border/70 px-4 py-3 text-sm">
                                <span id="image-name" class="min-w-0 truncate text-muted-foreground"></span>
                                <button type="button" id="image-clear" class="btn btn-ghost btn-sm text-muted-foreground hover:text-foreground">
                                    Clear selection
                                </button>
                            </figcaption>
                        </figure>
                    </div>

                    @error('image')
                        <p id="image-error" class="{{ $errorText }}">{{ $message }}</p>
                    @enderror
                </fieldset>

                {{-- Actions --}}
                <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
                    <a href="{{ $backUrl }}" class="btn btn-ghost btn-lg">Cancel</a>
                    <button type="submit" id="save-button" class="btn btn-lg">
                        <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4.5 10.5 8 14l7.5-8" />
                        </svg>
                        Save changes
                    </button>
                </div>
            </form>

            {{-- Sticky Side Panel --}}
            <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
                <section class="surface-card rounded-3xl p-6">
                    <h2 class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">Details</h2>
                    <dl class="mt-4 space-y-4 text-sm">
                        <div>
                            <dt class="text-xs text-muted-foreground">Added</dt>
                            <dd class="mt-1 font-medium text-foreground">
                                @if ($idea->created_at)
                                    <time datetime="{{ $idea->created_at->toIso8601String() }}"
                                          title="{{ $idea->created_at->format('M j, Y, g:i A') }}">{{ $idea->created_at->diffForHumans() }}</time>
                                @else
                                    Unknown
                                @endif
                            </dd>
                        </div>
                        <div class="border-t border-border/60 pt-4">
                            <dt class="text-xs text-muted-foreground">Last edited</dt>
                            <dd class="mt-1 font-medium text-foreground">
                                @if ($idea->updated_at)
                                    <time datetime="{{ $idea->updated_at->toIso8601String() }}"
                                          title="{{ $idea->updated_at->format('M j, Y, g:i A') }}">{{ $idea->updated_at->diffForHumans() }}</time>
                                @else
                                    Never
                                @endif
                            </dd>
                        </div>
                    </dl>
                </section>

                @if (Route::has('idea.destroy'))
                    <section class="rounded-3xl border border-red-500/25 bg-red-500/5 p-6">
                        <h2 class="text-sm font-semibold text-foreground">Danger zone</h2>
                        <p class="mt-1 text-xs leading-relaxed text-muted-foreground">Deleting removes this idea and all of its steps permanently.</p>
                        <button type="button"
                                onclick="document.getElementById('delete-dialog').showModal()"
                                class="btn btn-danger mt-4 w-full">
                            Delete idea
                        </button>
                    </section>
                @endif
            </aside>
        </div>

        @if (Route::has('idea.destroy'))
            <dialog id="delete-dialog" aria-labelledby="delete-title"
                    class="m-auto w-[calc(100%-2rem)] max-w-md rounded-3xl border border-border-strong bg-card p-6 text-foreground shadow-2xl shadow-black/70 backdrop:bg-black/70 backdrop:backdrop-blur-sm">
                <div class="flex items-start gap-4">
                    <div class="grid size-11 shrink-0 place-items-center rounded-2xl bg-red-500/15 text-red-400 ring-1 ring-red-500/25">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 6h18" />
                            <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                            <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                        </svg>
                    </div>
                    <div>
                        <h2 id="delete-title" class="text-lg font-semibold tracking-tight text-foreground">Delete this idea?</h2>
                        <p class="mt-1.5 text-sm leading-relaxed text-muted-foreground text-pretty">
                            “{{ \Illuminate\Support\Str::limit($idea->title, 80) }}” will be permanently removed.
                        </p>
                    </div>
                </div>
                <div class="mt-6 flex flex-wrap justify-end gap-2.5">
                    <form method="dialog">
                        <button class="btn btn-outlined">Keep it</button>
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
    </div>

    <script>
        (() => {
            const MAX_LINKS = 10;
            const list = document.getElementById('link-list');
            const addButton = document.getElementById('add-link');
            const template = document.getElementById('link-template');
            const form = document.getElementById('edit-idea-form');
            const saveButton = document.getElementById('save-button');

            const syncAddButton = () => {
                addButton.disabled = list.children.length >= MAX_LINKS;
            };

            addButton.addEventListener('click', () => {
                if (list.children.length >= MAX_LINKS) return;
                list.appendChild(template.content.cloneNode(true));
                const rows = list.querySelectorAll('.link-row');
                const input = rows[rows.length - 1].querySelector('input');
                input.setAttribute('aria-label', 'Link ' + rows.length);
                input.focus();
                syncAddButton();
            });

            list.addEventListener('click', (event) => {
                const remove = event.target.closest('[data-remove]');
                if (!remove) return;
                remove.closest('.link-row').remove();
                list.querySelectorAll('.link-row input').forEach((input, i) => {
                    input.setAttribute('aria-label', 'Link ' + (i + 1));
                });
                syncAddButton();
                addButton.focus();
            });

            form.addEventListener('submit', () => {
                saveButton.disabled = true;
                saveButton.textContent = 'Saving…';
            });

            syncAddButton();
        })();

        (() => {
            const MAX_STEPS = 20;
            const list = document.getElementById('step-list');
            if (!list) return;

            const addButton = document.getElementById('add-step');
            const template = document.getElementById('step-template');
            const empty = document.getElementById('steps-empty');
            let nextIndex = list.querySelectorAll('.step-row').length;

            const refresh = () => {
                const rows = list.querySelectorAll('.step-row');
                rows.forEach((row, i) => {
                    row.querySelector('input[name$="[id]"]').name = `steps[${i}][id]`;
                    row.querySelector('input[type="hidden"][name$="[finished]"]').name = `steps[${i}][finished]`;
                    const checkbox = row.querySelector('input[type="checkbox"]');
                    checkbox.name = `steps[${i}][finished]`;
                    checkbox.setAttribute('aria-label', 'Step ' + (i + 1) + ' finished');
                    const textInput = row.querySelector('input[type="text"]');
                    textInput.name = `steps[${i}][description]`;
                    textInput.setAttribute('aria-label', 'Step ' + (i + 1));
                    row.querySelector('[data-move="up"]').disabled = i === 0;
                    row.querySelector('[data-move="down"]').disabled = i === rows.length - 1;
                });
                empty.classList.toggle('hidden', rows.length > 0);
                addButton.disabled = rows.length >= MAX_STEPS;
            };

            addButton.addEventListener('click', () => {
                if (list.children.length >= MAX_STEPS) return;
                const holder = document.createElement('ol');
                holder.innerHTML = template.innerHTML.replaceAll('__INDEX__', nextIndex++);
                const row = holder.firstElementChild;
                list.appendChild(row);
                refresh();
                row.querySelector('input[type="text"]').focus();
            });

            list.addEventListener('click', (event) => {
                const row = event.target.closest('.step-row');
                if (!row) return;

                if (event.target.closest('[data-remove-step]')) {
                    row.remove();
                    refresh();
                    addButton.focus();
                    return;
                }

                const move = event.target.closest('[data-move]');
                if (!move) return;
                const sibling = move.dataset.move === 'up' ? row.previousElementSibling : row.nextElementSibling;
                if (!sibling) return;
                if (move.dataset.move === 'up') {
                    list.insertBefore(row, sibling);
                } else {
                    list.insertBefore(sibling, row);
                }
                refresh();
                const target = row.querySelector('[data-move="' + move.dataset.move + '"]');
                (target && !target.disabled ? target : row.querySelector('input[type="text"]')).focus();
            });

            refresh();
        })();

        (() => {
            const input = document.getElementById('image');
            if (!input) return;

            const preview = document.getElementById('image-preview');
            const previewImg = document.getElementById('image-preview-img');
            const imageName = document.getElementById('image-name');
            const clearButton = document.getElementById('image-clear');
            let objectUrl = null;

            const clearPreview = () => {
                input.value = '';
                if (objectUrl) {
                    URL.revokeObjectURL(objectUrl);
                    objectUrl = null;
                }
                previewImg.src = '';
                imageName.textContent = '';
                preview.classList.add('hidden');
            };

            input.addEventListener('change', () => {
                const file = input.files?.[0];
                if (!file) {
                    clearPreview();
                    return;
                }
                if (objectUrl) URL.revokeObjectURL(objectUrl);
                objectUrl = URL.createObjectURL(file);
                previewImg.src = objectUrl;
                imageName.textContent = file.name;
                preview.classList.remove('hidden');
            });

            clearButton.addEventListener('click', clearPreview);
        })();
    </script>
</x-layout>
