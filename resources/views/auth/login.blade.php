<x-layout title="Log in">
    <x-form
        eyebrow="Welcome back"
        title="Log in to Idea"
        description="Pick up right where you left off and keep your plans moving."
    >
        <form action="/login" method="POST" class="space-y-4">
            @csrf

            <x-form.field
                name="email"
                label="Email address"
                type="email"
                placeholder="you@example.com"
                autocomplete="email"
                required
                autofocus
            />

            <x-form.field
                name="password"
                label="Password"
                type="password"
                placeholder="Enter your password"
                autocomplete="current-password"
                required
            />

            <button type="submit" class="btn btn-lg mt-2 w-full">
                Log in
                <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 10h12M11 5l5 5-5 5" />
                </svg>
            </button>
        </form>

        <x-slot:footer>
            New here?
            <a href="/register" class="font-medium text-primary underline-offset-4 transition-colors hover:underline">
                Create an account
            </a>
        </x-slot:footer>
    </x-form>
</x-layout>
