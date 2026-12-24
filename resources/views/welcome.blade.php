<x-layout title="Capture your thoughts">
    <section class="relative flex min-h-[calc(100dvh-10rem)] flex-col items-center justify-center py-16 text-center">
        <div class="bg-dot-grid pointer-events-none absolute inset-0 -z-10 [mask-image:radial-gradient(ellipse_at_center,black_30%,transparent_75%)]" aria-hidden="true"></div>
        <div class="pointer-events-none absolute top-1/2 -z-10 h-80 w-[34rem] max-w-full -translate-y-1/2 rounded-full bg-primary/10 blur-3xl" aria-hidden="true"></div>

        <div class="animate-fade-up max-w-2xl">
            <span class="inline-flex items-center gap-2 rounded-full border border-primary/25 bg-primary/10 px-3.5 py-1 text-xs font-medium text-primary">
                <span class="size-1.5 rounded-full bg-primary" aria-hidden="true"></span>
                Personal idea studio
            </span>

            <h1 class="mt-6 text-balance text-4xl font-semibold leading-[1.08] tracking-tight text-foreground sm:text-6xl">
                Capture your thoughts.
                <span class="text-primary">Make a plan.</span>
            </h1>

            <p class="mx-auto mt-5 max-w-lg text-base leading-relaxed text-muted-foreground sm:text-lg">
                Collect sparks, save reference links, break ambitious projects into simple steps, and move everything from pending to finished.
            </p>

            <div class="mt-9 flex flex-wrap items-center justify-center gap-3">
                @auth
                    <a href="{{ route('idea.index') }}" class="btn btn-lg">
                        Open your ideas
                    </a>
                @else
                    <a href="/register" class="btn btn-lg">
                        Get started free
                    </a>
                    <a href="/login" class="btn btn-outlined btn-lg">
                        Log in
                    </a>
                @endauth
            </div>
        </div>
    </section>
</x-layout>
