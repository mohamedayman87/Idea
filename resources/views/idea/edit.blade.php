@php
    // Existing links may be an array or a (possibly double-encoded) JSON string, same as the card.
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

    // Steps are optional: the section only renders if the Idea model has a `step` relation
    // whose rows have `description` and `finished` columns.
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
        'pending'     => ['label' => 'Pending',     'hint' => 'Not started yet', 'filled' => 1, 'bar' => 'bg-amber-500'],
        'in_progress' => ['label' => 'In progress', 'hint' => 'Working on it',   'filled' => 2, 'bar' => 'bg-sky-500'],
        'finished'    => ['label' => 'Finished',    'hint' => 'All done',        'filled' => 3, 'bar' => 'bg-emerald-500'],
    ];

    $currentStatus = old(
        'status',
        $idea->status instanceof \BackedEnum ? $idea->status->value : $idea->status->label()
    );

    $field = 'w-full rounded-xl border bg-background px-4 py-3 text-sm placeholder:text-muted-foreground/70 transition-colors focus:outline-none focus:ring-2 focus:ring-foreground/20 motion-reduce:transition-none';
    $fieldOk = 'border-foreground/15 hover:border-foreground/30 focus:border-foreground/60';
    $fieldErr = 'border-red-500 focus:border-red-500 focus:ring-red-500/20';
    $errorText = 'mt-2 text-sm text-red-600 dark:text-red-400';

    $backUrl = Route::has('idea.show') ? route('idea.show', $idea) : '/ideas';
@endphp

<x-layout>
    <div>
        <header class="py-10 md:py-14">
            <a href="{{ $backUrl }}"
               class="-ml-1 inline-flex items-center gap-1 rounded-full py-1 pl-1 pr-3 text-sm text-muted-foreground transition-colors hover:text-foreground focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-foreground motion-reduce:transition-none">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                Back to idea
            </a>

            <h1 class="mt-6 text-4xl font-semibold tracking-tight md:text-5xl">Edit idea</h1>
            <p class="mt-3 max-w-prose text-base text-muted-foreground">
                Refine the thought, add the links that matter, and move it along as you make progress.
            </p>
        </header>

        <div class="grid gap-12 lg:grid-cols-[minmax(0,1fr)_16rem] lg:gap-16">
            <form id="edit-idea-form" method="POST" action="{{ route('idea.update', $idea) }}" enctype="multipart/form-data" class="space-y-9" novalidate>
                @csrf
                @method('PATCH')

                {{-- Title --}}
                <div>
                    <label for="title" class="block text-sm font-medium">Title</label>
                    <input id="title" name="title" type="text" required maxlength="255"
                           value="{{ old('title', $idea->title) }}"
                           placeholder="What's the idea?"
                           @if ($errors->has('title')) aria-invalid="true" aria-describedby="title-error" @endif
                           class="{{ $field }} mt-2 text-base {{ $errors->has('title') ? $fieldErr : $fieldOk }}">
                    @error('title')
                        <p id="title-error" class="{{ $errorText }}">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Description --}}
                <div>
                    <label for="description" class="block text-sm font-medium">Description</label>
                    <p id="description-hint" class="mt-1 text-sm text-muted-foreground">
                        Why it matters, what it could become, anything you don't want to forget.
                    </p>
                    <textarea id="description" name="description" rows="7"
                              aria-describedby="description-hint{{ $errors->has('description') ? ' description-error' : '' }}"
                              @if ($errors->has('description')) aria-invalid="true" @endif
                              class="{{ $field }} mt-3 resize-y leading-relaxed {{ $errors->has('description') ? $fieldErr : $fieldOk }}">{{ old('description', $idea->description) }}</textarea>
                    @error('description')
                        <p id="description-error" class="{{ $errorText }}">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Steps --}}
                @if ($hasSteps)
                    @php
                        $iconBtn = 'grid size-9 shrink-0 place-items-center rounded-lg text-muted-foreground transition-colors hover:bg-foreground/5 hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-foreground/50 disabled:pointer-events-none disabled:opacity-30 motion-reduce:transition-none';
                    @endphp
                    <fieldset>
                        <legend class="text-sm font-medium">Steps</legend>
                        <p class="mt-1 text-sm text-muted-foreground">Break the idea into small actions. Tick them off as you go.</p>

                        <p id="steps-empty" class="mt-3 rounded-xl border border-dashed border-foreground/20 px-4 py-6 text-center text-sm text-muted-foreground {{ count($stepRows) ? 'hidden' : '' }}">
                            No steps yet. Add the first thing you'd do.
                        </p>

                        <ol id="step-list" class="mt-3 space-y-2">
                            @foreach ($stepRows as $i => $step)
                                <li class="step-row">
                                    <div class="flex items-center gap-2 rounded-xl border border-foreground/15 py-1.5 pl-3 pr-1.5 transition-colors focus-within:border-foreground/60 motion-reduce:transition-none">
                                        <input type="hidden" name="steps[{{ $i }}][id]" value="{{ $step['id'] ?? '' }}">
                                        <input type="hidden" name="steps[{{ $i }}][finished]" value="0">
                                        <input type="checkbox" name="steps[{{ $i }}][finished]" value="1"
                                               @checked(! empty($step['finished']))
                                               aria-label="Step {{ $i + 1 }} finished"
                                               class="peer size-5 shrink-0 cursor-pointer rounded-md accent-foreground">
                                        <input type="text" name="steps[{{ $i }}][description]" value="{{ $step['description'] ?? '' }}"
                                               maxlength="255" placeholder="Describe the step"
                                               aria-label="Step {{ $i + 1 }}"
                                               @if ($errors->has("steps.$i.description")) aria-invalid="true" @endif
                                               class="min-w-0 flex-1 bg-transparent px-1 py-1.5 text-sm placeholder:text-muted-foreground/70 focus:outline-none peer-checked:text-muted-foreground peer-checked:line-through">
                                        <button type="button" data-move="up" class="{{ $iconBtn }}">
                                            <span class="sr-only">Move step up</span>
                                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m18 15-6-6-6 6" /></svg>
                                        </button>
                                        <button type="button" data-move="down" class="{{ $iconBtn }}">
                                            <span class="sr-only">Move step down</span>
                                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg>
                                        </button>
                                        <button type="button" data-remove-step class="{{ $iconBtn }}">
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

                        <button type="button" id="add-step"
                                class="mt-3 inline-flex items-center gap-2 rounded-full border border-foreground/15 px-4 py-2 text-sm font-medium transition-colors hover:border-foreground/40 hover:bg-foreground/5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-foreground/50 disabled:cursor-not-allowed disabled:opacity-50 motion-reduce:transition-none">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
                            Add step
                        </button>

                        <template id="step-template">
                            <li class="step-row">
                                <div class="flex items-center gap-2 rounded-xl border border-foreground/15 py-1.5 pl-3 pr-1.5 transition-colors focus-within:border-foreground/60 motion-reduce:transition-none">
                                    <input type="hidden" name="steps[__INDEX__][id]" value="">
                                    <input type="hidden" name="steps[__INDEX__][finished]" value="0">
                                    <input type="checkbox" name="steps[__INDEX__][finished]" value="1"
                                           class="peer size-5 shrink-0 cursor-pointer rounded-md accent-foreground">
                                    <input type="text" name="steps[__INDEX__][description]" maxlength="255" placeholder="Describe the step"
                                           class="min-w-0 flex-1 bg-transparent px-1 py-1.5 text-sm placeholder:text-muted-foreground/70 focus:outline-none peer-checked:text-muted-foreground peer-checked:line-through">
                                    <button type="button" data-move="up" class="{{ $iconBtn }}">
                                        <span class="sr-only">Move step up</span>
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m18 15-6-6-6 6" /></svg>
                                    </button>
                                    <button type="button" data-move="down" class="{{ $iconBtn }}">
                                        <span class="sr-only">Move step down</span>
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg>
                                    </button>
                                    <button type="button" data-remove-step class="{{ $iconBtn }}">
                                        <span class="sr-only">Remove step</span>
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12" /></svg>
                                    </button>
                                </div>
                            </li>
                        </template>
                    </fieldset>
                @endif

                {{-- Status --}}
                <fieldset>
                    <legend class="text-sm font-medium">Status</legend>
                    <div class="mt-3 grid gap-3 sm:grid-cols-3">
                        @foreach ($statuses as $value => $status)
                            <label class="relative block cursor-pointer">
                                <input type="radio" name="status" value="{{ $value }}" class="peer sr-only"
                                       @checked($currentStatus === $value)>
                                <div class="flex h-full flex-col gap-3 rounded-xl border border-foreground/15 p-4 transition-colors hover:border-foreground/40 peer-checked:border-foreground peer-checked:bg-foreground/5 peer-checked:ring-1 peer-checked:ring-foreground peer-focus-visible:ring-2 peer-focus-visible:ring-foreground/50 peer-focus-visible:ring-offset-2 peer-focus-visible:ring-offset-background motion-reduce:transition-none">
                                    <span class="flex w-14 gap-0.5" aria-hidden="true">
                                        @foreach ($statuses as $i => $stage)
                                            <span @class([
                                                'h-1.5 flex-1 rounded-full',
                                                $status['bar'] => $stage['filled'] <= $status['filled'],
                                                'bg-foreground/15' => $stage['filled'] > $status['filled'],
                                            ])></span>
                                        @endforeach
                                    </span>
                                    <span>
                                        <span class="block text-sm font-medium">{{ $status['label'] }}</span>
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

                {{-- Links --}}
                <fieldset>
                    <legend class="text-sm font-medium">Links</legend>
                    <p class="mt-1 text-sm text-muted-foreground">References, inspiration, or anything related. Only http and https links work.</p>

                    <ul id="link-list" class="mt-3 space-y-3">
                        @foreach ($linkRows as $i => $url)
                            <li class="link-row">
                                <div class="flex items-center gap-2">
                                    <input type="url" name="links[]" value="{{ $url }}" inputmode="url"
                                           placeholder="https://example.com"
                                           aria-label="Link {{ $i + 1 }}"
                                           @if ($errors->has("links.$i")) aria-invalid="true" @endif
                                           class="{{ $field }} {{ $errors->has("links.$i") ? $fieldErr : $fieldOk }}">
                                    <button type="button" data-remove
                                            class="grid size-11 shrink-0 place-items-center rounded-xl border border-foreground/15 text-muted-foreground transition-colors hover:border-foreground/40 hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-foreground/50 motion-reduce:transition-none">
                                        <span class="sr-only">Remove link</span>
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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

                    <button type="button" id="add-link"
                            class="mt-3 inline-flex items-center gap-2 rounded-full border border-foreground/15 px-4 py-2 text-sm font-medium transition-colors hover:border-foreground/40 hover:bg-foreground/5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-foreground/50 disabled:cursor-not-allowed disabled:opacity-50 motion-reduce:transition-none">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        Add link
                    </button>

                    <template id="link-template">
                        <li class="link-row">
                            <div class="flex items-center gap-2">
                                <input type="url" name="links[]" inputmode="url" placeholder="https://example.com"
                                       class="{{ $field }} {{ $fieldOk }}">
                                <button type="button" data-remove
                                        class="grid size-11 shrink-0 place-items-center rounded-xl border border-foreground/15 text-muted-foreground transition-colors hover:border-foreground/40 hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-foreground/50 motion-reduce:transition-none">
                                    <span class="sr-only">Remove link</span>
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M18 6 6 18M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </li>
                    </template>
                </fieldset>

                {{-- Image --}}
                <fieldset>
                    <legend class="text-sm font-medium">Image</legend>
                    <p id="image-hint" class="mt-1 text-sm text-muted-foreground">
                        PNG, JPEG, or WebP up to 5 MB. Leave empty to keep the current image.
                    </p>

                    @if ($idea->image_path)
                        <figure class="mt-3 overflow-hidden rounded-xl border border-foreground/15">
                            <img src="{{ asset('storage/' . $idea->image_path) }}"
                                 alt="Current image for {{ $idea->title }}"
                                 class="aspect-video w-full object-cover">
                            <figcaption class="flex items-center justify-between gap-4 border-t border-foreground/10 px-4 py-3 text-sm">
                                <span class="text-muted-foreground">Current image</span>
                                <label class="inline-flex cursor-pointer items-center gap-2 text-red-600 dark:text-red-400">
                                    <input type="checkbox" name="remove_image" value="1"
                                           @checked(old('remove_image'))
                                           class="size-4 cursor-pointer rounded accent-red-600">
                                    <span>Remove image</span>
                                </label>
                            </figcaption>
                        </figure>
                    @endif

                    <div class="mt-3">
                        <label for="image"
                               class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-xl border border-dashed px-6 py-8 text-center transition-colors hover:border-foreground/40 hover:bg-foreground/5 focus-within:outline-none focus-within:ring-2 focus-within:ring-foreground/50 motion-reduce:transition-none {{ $errors->has('image') ? 'border-red-500' : 'border-foreground/20' }}">
                            <input id="image" type="file" name="image"
                                   accept="image/png,image/jpeg,image/webp"
                                   aria-describedby="image-hint{{ $errors->has('image') ? ' image-error' : '' }}"
                                   @if ($errors->has('image')) aria-invalid="true" @endif
                                   class="sr-only">
                            <svg class="size-6 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
                                <circle cx="8.5" cy="8.5" r="1.5" />
                                <path d="m21 15-5-5L5 21" />
                            </svg>
                            <span class="text-sm font-medium">
                                {{ $idea->image_path ? 'Choose a new image to replace it' : 'Choose an image' }}
                            </span>
                            <span class="text-xs text-muted-foreground">PNG, JPG, or WebP</span>
                        </label>

                        <figure id="image-preview" class="mt-3 hidden overflow-hidden rounded-xl border border-foreground/15">
                            <img id="image-preview-img" src="" alt="Preview of the selected image"
                                 class="aspect-video w-full object-cover">
                            <figcaption class="flex items-center justify-between gap-4 border-t border-foreground/10 px-4 py-3 text-sm">
                                <span id="image-name" class="min-w-0 truncate text-muted-foreground"></span>
                                <button type="button" id="image-clear"
                                        class="shrink-0 text-sm font-medium text-muted-foreground transition-colors hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-foreground/50">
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
                <div class="flex flex-wrap items-center gap-3 border-t border-foreground/10 pt-8">
                    <button type="submit" id="save-button"
                            class="inline-flex items-center rounded-full bg-foreground px-6 py-3 text-sm font-medium text-background transition hover:opacity-85 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-foreground disabled:opacity-60 motion-reduce:transition-none">
                        Save changes
                    </button>
                    <a href="{{ $backUrl }}"
                       class="inline-flex items-center rounded-full px-5 py-3 text-sm font-medium text-muted-foreground transition-colors hover:bg-foreground/5 hover:text-foreground focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-foreground motion-reduce:transition-none">
                        Cancel
                    </a>
                </div>
            </form>

            {{-- Side panel --}}
            <aside class="space-y-10 lg:pt-7">
                <dl class="space-y-5 text-sm">
                    <div>
                        <dt class="text-muted-foreground">Added</dt>
                        <dd class="mt-1 font-medium">
                            @if ($idea->created_at)
                                <time datetime="{{ $idea->created_at->toIso8601String() }}"
                                      title="{{ $idea->created_at->format('M j, Y, g:i A') }}">{{ $idea->created_at->diffForHumans() }}</time>
                            @else
                                Unknown
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-muted-foreground">Last edited</dt>
                        <dd class="mt-1 font-medium">
                            @if ($idea->updated_at)
                                <time datetime="{{ $idea->updated_at->toIso8601String() }}"
                                      title="{{ $idea->updated_at->format('M j, Y, g:i A') }}">{{ $idea->updated_at->diffForHumans() }}</time>
                            @else
                                Never
                            @endif
                        </dd>
                    </div>
                </dl>

                @if (Route::has('idea.destroy'))
                    <div class="border-t border-foreground/10 pt-8">
                        <h2 class="text-sm font-medium">Delete this idea</h2>
                        <p class="mt-1 text-sm text-muted-foreground">This removes it for good and can't be undone.</p>
                        <button type="button" onclick="document.getElementById('delete-dialog').showModal()"
                                class="mt-4 inline-flex items-center rounded-full border border-red-500/40 px-5 py-2.5 text-sm font-medium text-red-600 transition-colors hover:bg-red-500/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500/50 dark:text-red-400 motion-reduce:transition-none">
                            Delete idea
                        </button>
                    </div>
                @endif
            </aside>
        </div>

        @if (Route::has('idea.destroy'))
            <dialog id="delete-dialog" aria-labelledby="delete-title"
                    class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-foreground/15 bg-background p-6 text-foreground backdrop:bg-black/50">
                <h2 id="delete-title" class="text-lg font-semibold tracking-tight">Delete this idea?</h2>
                <p class="mt-2 text-sm text-muted-foreground text-pretty">
                    “{{ \Illuminate\Support\Str::limit($idea->title, 80) }}” will be permanently removed.
                </p>
                <div class="mt-6 flex flex-wrap justify-end gap-3">
                    <form method="dialog">
                        <button class="rounded-full px-5 py-2.5 text-sm font-medium text-muted-foreground transition-colors hover:bg-foreground/5 hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-foreground/50 motion-reduce:transition-none">
                            Keep it
                        </button>
                    </form>
                    <form method="POST" action="{{ route('idea.destroy', $idea) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="rounded-full bg-red-600 px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-red-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500/50 focus-visible:ring-offset-2 focus-visible:ring-offset-background motion-reduce:transition-none">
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

            // Keeps numbering, field names, empty message and move buttons in step with the list.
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
                // The button may now be disabled (top or bottom of the list), so fall back to its twin.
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