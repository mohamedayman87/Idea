<x-layout>
    <x-form title="edit your account" description="Start tracking your idea today">
        <form action="/profile" method="POST" class="mt-10 space-y-4">
            @csrf
            @method("PATCH")

            <x-form.field name="name" label="name" :value="$user->name" />
            <x-form.field name="email" label="email" type="email" :value="$user->email" />
            <x-form.field name="password" label="password" type="password" />

            <button type="submit" class="btn mt-2 h-10 w-full">Update Account</button>
        </form>
    </x-form>
</x-layout>