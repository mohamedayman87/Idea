@php
    // Full class names live here so Tailwind can see them.
    $statuses = [
        'pending' => ['label' => 'Pending', 'text' => 'peer-checked:text-amber-400', 'n' => 1],
        'in_progress' => ['label' => 'In progress', 'text' => 'peer-checked:text-sky-400', 'n' => 2],
        'finished' => ['label' => 'Finished', 'text' => 'peer-checked:text-emerald-400', 'n' => 3],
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

    $inputClasses = 'w-full rounded-xl border border-white/10 bg-transparent px-4 py-3 text-white placeholder:text-white/30 transition-colors focus:border-white/50 focus:outline-none';
@endphp

<x-layout>
    <style>
        /* The status rail: the same three segments you see on the cards and on the show page. */
        .rail { --step: 1; --c: #fbbf24; }
        .rail:has(input[value="in_progress"]:checked) { --step: 2; --c: #38bdf8; }
        .rail:has(input[value="finished"]:checked)    { --step: 3; --c: #34d399; }

        .seg-fill {
            background-color: var(--c);
            transform-origin: left center;
            transform: scaleX(clamp(0, calc(var(--step) - var(--n) + 1), 1));
            transition: transform 450ms cubic-bezier(.2, .7, .2, 1), background-color 300ms ease;
        }
        @media (prefers-reduced-motion: reduce) {
            .seg-fill { transition: none; }
        }
    </style>

    <x-back />

    <div class="py-10 md:py-14">
        <form action="{{ route('idea.store') }}" method="POST" enctype="multipart/form-data" class="max-w-3xl">
            @csrf

            <h1 class="sr-only">Create idea</h1>

            {{-- Title and description: written the way they'll be read --}}
            <div>
                <label for="title" class="sr-only">Title</label>
                <input id="title"
                       type="text"
                       name="title"
                       value="{{ old('title') }}"
                       placeholder="Name your idea"
                       required
                       maxlength="255"
                       autocomplete="off"
                       autofocus
                       @error('title') aria-invalid="true" aria-describedby="title-error" @enderror
                       class="w-full border-0 border-b border-white/10 bg-transparent pb-4 text-4xl font-semibold leading-[1.1] tracking-tight text-white placeholder:text-white/25 transition-colors focus:border-white focus:outline-none focus:ring-0 md:text-6xl">
                @error('title')
                    <p id="title-error" class="mt-3 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-8">
                <label for="description" class="sr-only">Description</label>
                <textarea id="description"
                          name="description"
                          rows="6"
                          placeholder="Write from your mind and turn on your creativity"
                          @error('description') aria-invalid="true" aria-describedby="description-error" @enderror
                          class="w-full resize-none rounded-2xl border border-white/10 bg-transparent px-5 py-4 text-lg leading-8 text-white/85 placeholder:text-white/30 transition-colors focus:border-white/50 focus:outline-none">{{ old('description') }}</textarea>
                @error('description')
                    <p id="description-error" class="mt-2 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Status --}}
            <fieldset class="mt-12 border-t border-white/10 pt-10">
                <legend class="text-base font-semibold text-white">Status</legend>
                <p class="mt-1 text-sm text-white/50">Where does this idea stand right now?</p>

                <div class="rail mt-6 grid max-w-xl grid-cols-3 gap-3">
                    @foreach ($statuses as $value => $status)
                        <label class="group cursor-pointer" style="--n: {{ $status['n'] }}">
                            <input type="radio"
                                   name="status"
                                   value="{{ $value }}"
                                   class="peer sr-only"
                                   @checked($selectedStatus === $value)>
                            <span class="block h-2.5 overflow-hidden rounded-full bg-white/10 transition-colors group-hover:bg-white/20 peer-focus-visible:outline-2 peer-focus-visible:outline-offset-4 peer-focus-visible:outline-white">
                                <span class="seg-fill block h-full w-full rounded-full"></span>
                            </span>
                            <span class="mt-3 block text-sm text-white/45 peer-checked:font-semibold {{ $status['text'] }}">
                                {{ $status['label'] }}
                            </span>
                        </label>
                    @endforeach
                </div>

                @error('status')
                    <p class="mt-3 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </fieldset>

            {{-- Links and steps --}}
            <div class="mt-12 grid gap-12 border-t border-white/10 pt-10 md:grid-cols-2 md:gap-10">
                {{-- Links --}}
                <fieldset>
                    <legend class="text-base font-semibold text-white">Links</legend>
                    <p class="mt-1 text-sm text-white/50">Add anything worth coming back to.</p>

                    <ul id="link-list" class="mt-5 space-y-3">
                        @foreach ($oldLinks as $i => $link)
                            <li class="flex items-start gap-2" data-link-row>
                                <div class="min-w-0 flex-1">
                                    <input type="url"
                                           name="links[]"
                                           value="{{ $link }}"
                                           placeholder="https://example.com"
                                           aria-label="Link"
                                           autocomplete="off"
                                           class="{{ $inputClasses }}">
                                    @error('links.' . $i)
                                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>
                                <button type="button" data-remove-link
                                        class="mt-1.5 inline-flex size-9 shrink-0 items-center justify-center rounded-full text-white/45 transition-colors hover:bg-white/10 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                                        aria-label="Remove link">
                                    <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true"><path d="M5 5l10 10M15 5 5 15" /></svg>
                                </button>
                            </li>
                        @endforeach
                    </ul>

                    @error('links')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror

                    <button type="button" id="add-link"
                            class="mt-4 inline-flex items-center gap-2 rounded-full px-1 py-1.5 text-sm font-medium text-white/70 transition-colors hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                        <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true"><path d="M10 4v12M4 10h12" /></svg>
                        Add another link
                    </button>
                </fieldset>

                {{-- Steps --}}
                <fieldset>
                    <legend class="text-base font-semibold text-white">Steps</legend>
                    <p class="mt-1 text-sm text-white/50">Break the idea into small steps you can check off.</p>

                    <ul id="step-list" class="mt-5 space-y-3">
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
                                           class="{{ $inputClasses }}">
                                    @error('steps.' . $i)
                                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>
                                <button type="button" data-remove-step
                                        class="mt-1.5 inline-flex size-9 shrink-0 items-center justify-center rounded-full text-white/45 transition-colors hover:bg-white/10 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                                        aria-label="Remove step">
                                    <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true"><path d="M5 5l10 10M15 5 5 15" /></svg>
                                </button>
                            </li>
                        @endforeach
                    </ul>

                    @error('steps')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror

                    <button type="button" id="add-step"
                            class="mt-4 inline-flex items-center gap-2 rounded-full px-1 py-1.5 text-sm font-medium text-white/70 transition-colors hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                        <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true"><path d="M10 4v12M4 10h12" /></svg>
                        Add another step
                    </button>
                </fieldset>
            </div>

            {{-- Image --}}
            <div class="mt-12 border-t border-white/10 pt-10">
                <div class="max-w-xl">
                    <p class="text-base font-semibold text-white" id="image-heading">Image</p>
                    <p class="mt-1 text-sm text-white/50">A sketch, screenshot or reference photo.</p>

                    <div class="mt-5">
                        <label id="dropzone"
                               class="relative flex aspect-video cursor-pointer flex-col items-center justify-center gap-2 rounded-2xl border border-dashed border-white/20 px-6 text-center transition-colors hover:border-white/40 has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-offset-2 has-[:focus-visible]:outline-white">
                            <input id="image"
                                   type="file"
                                   name="image"
                                   accept="image/png,image/jpeg,image/webp"
                                   aria-labelledby="image-heading"
                                   class="absolute inset-0 size-full cursor-pointer opacity-0">
                            <svg class="size-7 text-white/50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="16" rx="3" /><circle cx="9" cy="10" r="1.75" /><path d="m21 16-5-5-8 8" />
                            </svg>
                            <span class="text-sm font-medium text-white">Choose an image or drop it here</span>
                            <span class="text-sm text-white/45">JPG, PNG or WebP, up to 2 MB</span>
                        </label>

                        <figure id="image-preview" class="hidden">
                            <img id="image-preview-img" src="" alt="Preview of the selected image"
                                 class="aspect-video w-full rounded-2xl border border-white/10 object-cover">
                            <figcaption class="mt-3 flex items-center justify-between gap-3 text-sm">
                                <span id="image-name" class="min-w-0 truncate text-white/60"></span>
                                <button type="button" id="image-remove"
                                        class="shrink-0 rounded-md px-1 font-medium text-white/80 underline underline-offset-4 hover:text-white hover:no-underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                                    Remove image
                                </button>
                            </figcaption>
                        </figure>
                    </div>

                    @error('image')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Actions --}}
            <div class="mt-14 flex items-center gap-6 border-t border-white/10 pt-8">
                <button type="submit"
                        class="inline-flex items-center justify-center rounded-full bg-white px-7 py-3 text-sm font-semibold text-black transition-colors hover:bg-white/85 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                    Save idea
                </button>
                <a href="{{ route('idea.index') }}"
                   class="rounded-md px-1 text-sm font-medium text-white/60 transition-colors hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <template id="link-row-template">
        <li class="flex items-start gap-2" data-link-row>
            <div class="min-w-0 flex-1">
                <input type="url" name="links[]" placeholder="https://example.com" aria-label="Link" autocomplete="off"
                       class="{{ $inputClasses }}">
            </div>
            <button type="button" data-remove-link
                    class="mt-1.5 inline-flex size-9 shrink-0 items-center justify-center rounded-full text-white/45 transition-colors hover:bg-white/10 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                    aria-label="Remove link">
                <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true"><path d="M5 5l10 10M15 5 5 15" /></svg>
            </button>
        </li>
    </template>

    <template id="step-row-template">
        <li class="flex items-start gap-2" data-step-row>
            <div class="min-w-0 flex-1">
                <input type="text" name="steps[]" placeholder="Describe a step" aria-label="Step" maxlength="255" autocomplete="off"
                       class="{{ $inputClasses }}">
            </div>
            <button type="button" data-remove-step
                    class="mt-1.5 inline-flex size-9 shrink-0 items-center justify-center rounded-full text-white/45 transition-colors hover:bg-white/10 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                    aria-label="Remove step">
                <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true"><path d="M5 5l10 10M15 5 5 15" /></svg>
            </button>
        </li>
    </template>

    <script>
        (() => {
            // ---- Description grows with its content ---------------------------------
            const description = document.getElementById('description');
            const grow = () => {
                description.style.height = 'auto';
                description.style.height = description.scrollHeight + 'px';
            };
            description.addEventListener('input', grow);
            grow();

            // ---- Links and steps: add and remove rows --------------------------------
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

            // ---- Image: preview and remove -------------------------------------------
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
                dropzone.addEventListener(type, () => dropzone.classList.add('border-white/60', 'bg-white/5')));
            ['dragleave', 'drop'].forEach((type) =>
                dropzone.addEventListener(type, () => dropzone.classList.remove('border-white/60', 'bg-white/5')));
        })();
    </script>
</x-layout>