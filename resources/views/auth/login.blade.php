<x-layout>
    <x-form title="Log in" description="Start tracking your idea today">
        <form action="/login" method="POST" class="mt-10 space-y-4">
            @csrf

            <x-form.field name="email" label="email" type="email" />
            <x-form.field name="password" label="password" type="password" />

            <button type="submit" class="btn mt-2 h-10 w-full">Log in</button>
        </form>
    </x-form>
</x-layout>