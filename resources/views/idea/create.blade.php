@php
    $statuses = [
        'pending'     => ['label' => 'Pending',     'hint' => 'Not started yet', 'text' => 'peer-checked:text-amber-300',   'ring' => 'peer-checked:border-amber-400/50 peer-checked:bg-amber-400/8',   'n' => 1],
        'in_progress' => ['label' => 'In progress', 'hint' => 'Actively moving', 'text' => 'peer-checked:text-sky-300',     'ring' => 'peer-checked:border-sky-400/50 peer-checked:bg-sky-400/8',       'n' => 2],
        'finished'    => ['label' => 'Finished',    'hint' => 'All wrapped up',  'text' => 'peer-checked:text-emerald-300', 'ring' => 'peer-checked:border-emerald-400/50 peer-checked:bg-emerald-400/8', 'n' => 3],
    ];
    $selectedStatus = old('status', 'pending');

    $oldLinks = old('links', ['']);
    if (! is_array($oldLinks) || count($oldLinks) === 0) {
        $oldLinks = [''];
    }

    $steps = old('steps', ['']);
    if (! is_array($steps) || count($steps) === 0) {
        $steps = [''];
    }
@endphp

<x-layout title="New idea">
    <style>
        .rail { --step: 1; --c: #fbbf24; }
        .rail:has(input[value="in_progress"]:checked) { --step: 2; --c: #38bdf8; }
        .rail:has(input[value="finished"]:checked)    { --step: 3; --c: #34d399; }

        .seg-fill {
            background-color: var(--c);
            transform-origin: left center;
            transform: scaleX(clamp(0, calc(var(--step) - var(--n) + 1), 1));
            transition: transform 420ms cubic-bezier(.2, .7, .2, 1), background-color 280ms ease;
        }
        @media (prefers-reduced-motion: reduce) {
            .seg-fill { transition: none; }
        }
    </style>

    <div class="mx-auto max-w-4xl py-10 md:py-14">
        <x-back />

        <header class="animate-fade-up mt-6">
            <h1 class="text-3xl font-semibold tracking-tight text-foreground sm:text-4xl">New idea</h1>
            <p class="mt-2 text-sm text-muted-foreground sm:text-base">
                Give it a name, sketch out the details, and add any links or first steps.
            </p>
        </header>

        <form id="create-idea-form" action="{{ route('idea.store') }}" method="POST" enctype="multipart/form-data" class="mt-8 space-y-6">
            @csrf

            {{-- Core Details Card --}}
            <section class="surface-card rounded-3xl p-6 sm:p-8">
                <div>
                    <label for="title" class="sr-only">Title</label>
                    <input id="title"
                           type="text"
                           name="title"
                           value="{{ old('title') }}"
                           placeholder="Name your idea…"
                           required
                           maxlength="255"
                           autocomplete="off"
                           autofocus
                           @error('title') aria-invalid="true" aria-describedby="title-error" @enderror
                           class="w-full border-0 border-b border-border bg-transparent pb-4 text-3xl font-semibold leading-[1.15] tracking-tight text-foreground placeholder:text-muted-foreground/45 caret-primary transition-colors focus:border-primary focus:outline-none sm:text-4xl">
                    @error('title')
                        <p id="title-error" class="mt-2.5 text-xs font-medium text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-6">
                    <label for="description" class="label">Description</label>
                    <textarea id="description"
                              name="description"
                              rows="5"
                              placeholder="Write from your mind — why it matters, what it could become, anything you don't want to forget."
                              @error('description') aria-invalid="true" aria-describedby="description-error" @enderror
                              class="textarea resize-none">{{ old('description') }}</textarea>
                    @error('description')
                        <p id="description-error" class="mt-2 text-xs font-medium text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </section>

            {{-- Status Card --}}
            <fieldset class="surface-card rounded-3xl p-6 sm:p-8">
                <legend class="text-base font-semibold text-foreground">Status</legend>
                <p class="mt-1 text-sm text-muted-foreground">Where does this idea stand right now?</p>

                <div class="rail mt-5 grid gap-3 sm:grid-cols-3">
                    @foreach ($statuses as $value => $status)
                        <label class="group relative block cursor-pointer" style="--n: {{ $status['n'] }}">
                            <input type="radio"
                                   name="status"
                                   value="{{ $value }}"
                                   class="peer sr-only"
                                   @checked($selectedStatus === $value)>
                            <div class="flex h-full flex-col gap-3 rounded-2xl border border-border bg-background/50 p-4 transition-all hover:border-border-strong peer-focus-visible:ring-2 peer-focus-visible:ring-primary/60 {{ $status['ring'] }}">
                                <span class="block h-2 overflow-hidden rounded-full bg-foreground/10">
                                    <span class="seg-fill block h-full w-full rounded-full"></span>
                                </span>
                                <span>
                                    <span class="block text-sm font-semibold text-foreground/80 transition-colors {{ $status['text'] }}">
                                        {{ $status['label'] }}
                                    </span>
                                    <span class="mt-0.5 block text-xs text-muted-foreground">{{ $status['hint'] }}</span>
                                </span>
                            </div>
                        </label>
                    @endforeach
                </div>

                @error('status')
                    <p class="mt-3 text-xs font-medium text-red-400">{{ $message }}</p>
                @enderror
            </fieldset>

            {{-- Links & Steps Grid --}}
            <div class="grid gap-6 md:grid-cols-2">
                {{-- Links --}}
                <fieldset class="surface-card rounded-3xl p-6">
                    <legend class="text-base font-semibold text-foreground">Links</legend>
                    <p class="mt-1 text-sm text-muted-foreground">Save references or inspiration to revisit later.</p>

                    <ul id="link-list" class="mt-5 space-y-2.5">
                        @foreach ($oldLinks as $i => $link)
                            <li class="flex items-start gap-2" data-link-row>
                                <div class="min-w-0 flex-1">
                                    <input type="url"
                                           name="links[]"
                                           value="{{ $link }}"
                                           placeholder="https://example.com"
                                           aria-label="Link"
                                           autocomplete="off"
                                           class="input">
                                    @error('links.' . $i)
                                        <p class="mt-1.5 text-xs font-medium text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>
                                <button type="button" data-remove-link
                                        class="mt-1 inline-flex size-9 shrink-0 items-center justify-center rounded-xl text-muted-foreground transition-colors hover:bg-foreground/10 hover:text-foreground focus-visible:outline-2 focus-visible:outline-primary"
                                        aria-label="Remove link">
                                    <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                                        <path d="M5 5l10 10M15 5 5 15" />
                                    </svg>
                                </button>
                            </li>
                        @endforeach
                    </ul>

                    @error('links')
                        <p class="mt-2 text-xs font-medium text-red-400">{{ $message }}</p>
                    @enderror

                    <button type="button" id="add-link" class="btn btn-outlined btn-sm mt-4">
                        <svg class="size-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M10 4v12M4 10h12" />
                        </svg>
                        Add another link
                    </button>
                </fieldset>

                {{-- Steps --}}
                <fieldset class="surface-card rounded-3xl p-6">
                    <legend class="text-base font-semibold text-foreground">Steps</legend>
                    <p class="mt-1 text-sm text-muted-foreground">Break the idea into small steps you can check off.</p>

                    <ul id="step-list" class="mt-5 space-y-2.5">
                        @foreach ($steps as $i => $step)
                            <li class="flex items-start gap-2" data-step-row>
                                <div class="min-w-0 flex-1">
                                    <input type="text"
                                           name="steps[]"
                                           value="{{ $step }}"
                                           placeholder="Describe a step"
                                           aria-label="Step"
                                           maxlength="255"
                                           autocomplete="off"
                                           class="input">
                                    @error('steps.' . $i)
                                        <p class="mt-1.5 text-xs font-medium text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>
                                <button type="button" data-remove-step
                                        class="mt-1 inline-flex size-9 shrink-0 items-center justify-center rounded-xl text-muted-foreground transition-colors hover:bg-foreground/10 hover:text-foreground focus-visible:outline-2 focus-visible:outline-primary"
                                        aria-label="Remove step">
                                    <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                                        <path d="M5 5l10 10M15 5 5 15" />
                                    </svg>
                                </button>
                            </li>
                        @endforeach
                    </ul>

                    @error('steps')
                        <p class="mt-2 text-xs font-medium text-red-400">{{ $message }}</p>
                    @enderror

                    <button type="button" id="add-step" class="btn btn-outlined btn-sm mt-4">
                        <svg class="size-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M10 4v12M4 10h12" />
                        </svg>
                        Add another step
                    </button>
                </fieldset>
            </div>

            {{-- Cover Image Card --}}
            <section class="surface-card rounded-3xl p-6 sm:p-8" aria-labelledby="image-heading">
                <p class="text-base font-semibold text-foreground" id="image-heading">Cover image</p>
                <p class="mt-1 text-sm text-muted-foreground">Optional sketch, screenshot, or reference photo.</p>

                <div class="mt-5 max-w-xl">
                    <label id="dropzone"
                           class="relative flex aspect-video cursor-pointer flex-col items-center justify-center gap-2.5 rounded-2xl border border-dashed border-border-strong bg-background/45 px-6 text-center transition-colors hover:border-primary/50 hover:bg-primary/5 has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-primary">
                        <input id="image"
                               type="file"
                               name="image"
                               accept="image/png,image/jpeg,image/webp"
                               aria-labelledby="image-heading"
                               class="absolute inset-0 size-full cursor-pointer opacity-0">
                        <span class="grid size-12 place-items-center rounded-2xl bg-foreground/6 text-muted-foreground">
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="16" rx="3" />
                                <circle cx="9" cy="10" r="1.75" />
                                <path d="m21 16-5-5-8 8" />
                            </svg>
                        </span>
                        <span class="text-sm font-medium text-foreground">Choose an image or drop it here</span>
                        <span class="text-xs text-muted-foreground">JPG, PNG, or WebP — up to 5 MB</span>
                    </label>

                    <figure id="image-preview" class="hidden overflow-hidden rounded-2xl border border-border bg-background/60">
                        <img id="image-preview-img" src="" alt="Preview of the selected image" class="aspect-video w-full object-cover">
                        <figcaption class="flex items-center justify-between gap-3 border-t border-border/70 px-4 py-3 text-sm">
                            <span id="image-name" class="min-w-0 truncate text-muted-foreground"></span>
                            <button type="button" id="image-remove" class="btn btn-ghost btn-sm text-red-400 hover:bg-red-500/10 hover:text-red-300">
                                Remove
                            </button>
                        </figcaption>
                    </figure>
                </div>

                @error('image')
                    <p class="mt-2.5 text-xs font-medium text-red-400">{{ $message }}</p>
                @enderror
            </section>

            {{-- Actions --}}
            <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
                <a href="{{ route('idea.index') }}" class="btn btn-ghost btn-lg">Cancel</a>
                <button type="submit" id="save-button" class="btn btn-lg">
                    <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4.5 10.5 8 14l7.5-8" />
                    </svg>
                    Save idea
                </button>
            </div>
        </form>
    </div>

    <template id="link-row-template">
        <li class="flex items-start gap-2" data-link-row>
            <div class="min-w-0 flex-1">
                <input type="url" name="links[]" placeholder="https://example.com" aria-label="Link" autocomplete="off" class="input">
            </div>
            <button type="button" data-remove-link
                    class="mt-1 inline-flex size-9 shrink-0 items-center justify-center rounded-xl text-muted-foreground transition-colors hover:bg-foreground/10 hover:text-foreground focus-visible:outline-2 focus-visible:outline-primary"
                    aria-label="Remove link">
                <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                    <path d="M5 5l10 10M15 5 5 15" />
                </svg>
            </button>
        </li>
    </template>

    <template id="step-row-template">
        <li class="flex items-start gap-2" data-step-row>
            <div class="min-w-0 flex-1">
                <input type="text" name="steps[]" placeholder="Describe a step" aria-label="Step" maxlength="255" autocomplete="off" class="input">
            </div>
            <button type="button" data-remove-step
                    class="mt-1 inline-flex size-9 shrink-0 items-center justify-center rounded-xl text-muted-foreground transition-colors hover:bg-foreground/10 hover:text-foreground focus-visible:outline-2 focus-visible:outline-primary"
                    aria-label="Remove step">
                <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                    <path d="M5 5l10 10M15 5 5 15" />
                </svg>
            </button>
        </li>
    </template>

    <script>
        (() => {
            const description = document.getElementById('description');
            const grow = () => {
                description.style.height = 'auto';
                description.style.height = Math.max(description.scrollHeight, 130) + 'px';
            };
            description.addEventListener('input', grow);
            grow();

            const form = document.getElementById('create-idea-form');
            const saveButton = document.getElementById('save-button');
            form.addEventListener('submit', () => {
                saveButton.disabled = true;
                saveButton.textContent = 'Saving…';
            });

            const setupRepeater = ({ listId, addId, templateId, removeSelector, rowSelector }) => {
                const list = document.getElementById(listId);
                const template = document.getElementById(templateId);

                const addRow = (focus = true) => {
                    const row = template.content.firstElementChild.cloneNode(true);
                    list.appendChild(row);
                    if (focus) row.querySelector('input').focus();
                };

                document.getElementById(addId).addEventListener('click', () => addRow());

                list.addEventListener('click', (event) => {
                    const button = event.target.closest(removeSelector);
                    if (!button) return;
                    button.closest(rowSelector).remove();
                    if (list.children.length === 0) addRow(false);
                });
            };

            setupRepeater({ listId: 'link-list', addId: 'add-link', templateId: 'link-row-template',
                            removeSelector: '[data-remove-link]', rowSelector: '[data-link-row]' });
            setupRepeater({ listId: 'step-list', addId: 'add-step', templateId: 'step-row-template',
                            removeSelector: '[data-remove-step]', rowSelector: '[data-step-row]' });

            const input = document.getElementById('image');
            const dropzone = document.getElementById('dropzone');
            const preview = document.getElementById('image-preview');
            const previewImg = document.getElementById('image-preview-img');
            const imageName = document.getElementById('image-name');
            let objectUrl = null;

            const clearPreview = () => {
                if (objectUrl) URL.revokeObjectURL(objectUrl);
                objectUrl = null;
                input.value = '';
                previewImg.removeAttribute('src');
                preview.classList.add('hidden');
                dropzone.classList.remove('hidden');
            };

            input.addEventListener('change', () => {
                const file = input.files && input.files[0];
                if (!file) return clearPreview();

                if (objectUrl) URL.revokeObjectURL(objectUrl);
                objectUrl = URL.createObjectURL(file);
                previewImg.src = objectUrl;
                imageName.textContent = file.name;
                dropzone.classList.add('hidden');
                preview.classList.remove('hidden');
            });

            document.getElementById('image-remove').addEventListener('click', clearPreview);

            ['dragenter', 'dragover'].forEach((type) =>
                dropzone.addEventListener(type, () => dropzone.classList.add('border-primary', 'bg-primary/10')));
            ['dragleave', 'drop'].forEach((type) =>
                dropzone.addEventListener(type, () => dropzone.classList.remove('border-primary', 'bg-primary/10')));
        })();
    </script>
</x-layout>
