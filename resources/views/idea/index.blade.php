<x-layout>
    <div>
        <header class="py-8 md:py-12">
            <h1 class="text-3xl font-bold">Ideas</h1>
            <p class="mt-2 text-sm text-muted-foreground">Capture your thoughts. Make a plan.</p>
        </header>

        <div class="mt-10">
            @if ($ideas->isEmpty())
                <div class="rounded-xl border border-dashed border-foreground/20 px-6 py-16 text-center">
                    <p class="font-medium">No ideas yet</p>
                    <p class="mt-1 text-sm text-muted-foreground">Ideas you capture will show up here.</p>
                </div>
            @else
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($ideas as $idea)
                        <x-card
                            :idea="$idea"
                            :href="Route::has('idea.show') ? route('idea.show', $idea) : null"
                        />
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-layout>