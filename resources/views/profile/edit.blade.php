@php
    $initials = collect(explode(' ', trim($user->name)))
        ->filter()
        ->take(2)
        ->map(fn($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
@endphp

<x-layout title="Profile settings">
    <div class="mx-auto max-w-2xl py-10 md:py-14">
        <x-back />

        <header class="mt-6 flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                <div class="grid size-14 shrink-0 place-items-center rounded-2xl bg-primary/15 text-lg font-semibold text-primary ring-1 ring-primary/30 shadow-[0_0_24px_-6px_oklch(0.82_0.155_82/0.4)]">
                    {{ $initials ?: 'U' }}
                </div>
                <div class="min-w-0">
                    <h1 class="text-2xl font-semibold tracking-tight text-foreground sm:text-3xl">Profile settings</h1>
                    <p class="mt-0.5 truncate text-sm text-muted-foreground">{{ $user->email }}</p>
                </div>
            </div>

            @if ($user->created_at)
                <span class="inline-flex w-fit items-center gap-1.5 rounded-full border border-border bg-card/70 px-3 py-1 text-xs text-muted-foreground">
                    Member since {{ $user->created_at->format('M Y') }}
                </span>
            @endif
        </header>

        <section class="surface-card animate-fade-up mt-8 rounded-3xl p-6 sm:p-8" aria-labelledby="account-details-heading">
            <div class="border-b border-border/70 pb-5">
                <h2 id="account-details-heading" class="text-base font-semibold text-foreground">Account details</h2>
                <p class="mt-1 text-sm text-muted-foreground">Update your display name, email address, or password.</p>
            </div>

            <form action="/profile" method="POST" class="mt-6 space-y-5">
                @csrf
                @method('PATCH')

                <x-form.field
                    name="name"
                    label="Full name"
                    type="text"
                    :value="$user->name"
                    autocomplete="name"
                    required
                />

                <x-form.field
                    name="email"
                    label="Email address"
                    type="email"
                    :value="$user->email"
                    autocomplete="email"
                    required
                />

                <div class="border-t border-border/70 pt-5">
                    <x-form.field
                        name="password"
                        label="New password"
                        type="password"
                        placeholder="Leave blank to keep your current password"
                        autocomplete="new-password"
                        hint="Optional. Only fill this in if you want to change your password."
                    />
                </div>

                <div class="flex flex-wrap items-center gap-3 border-t border-border/70 pt-6">
                    <button type="submit" class="btn btn-lg">
                        Save changes
                    </button>
                    <a href="{{ route('idea.index') }}" class="btn btn-ghost btn-lg">
                        Cancel
                    </a>
                </div>
            </form>
        </section>
    </div>
</x-layout>
