<x-layout title="Create account">
    <x-form
        eyebrow="Get started"
        title="Create your account"
        description="A calm, focused workspace to capture ideas and turn them into action."
    >
        <form action="/register" method="POST" class="space-y-4">
            @csrf

            <x-form.field
                name="name"
                label="Full name"
                type="text"
                placeholder="Alex Morgan"
                autocomplete="name"
                required
                autofocus
            />

            <x-form.field
                name="email"
                label="Email address"
                type="email"
                placeholder="you@example.com"
                autocomplete="email"
                required
            />

            <x-form.field
                name="password"
                label="Password"
                type="password"
                placeholder="Create a strong password"
                autocomplete="new-password"
                hint="Use at least 8 characters with a mix of letters and numbers."
                required
            />

            <button type="submit" class="btn btn-lg mt-2 w-full">
                Create account
                <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 10h12M11 5l5 5-5 5" />
                </svg>
            </button>
        </form>

        <x-slot:footer>
            Already have an account?
            <a href="/login" class="font-medium text-primary underline-offset-4 transition-colors hover:underline">
                Log in
            </a>
        </x-slot:footer>
    </x-form>
</x-layout>
