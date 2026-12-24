<nav class="border-b border-border px-6">
    <div class="max-w-7xl mx-auto h-16 flex items-center justify-between">
        <div>
            <a href="/">
                <img src="{{ asset('Images/idea_white_no_bg.png') }}" alt="idea logo" width="150" height="10">
            </a>
        </div>

        <div class="flex gap-x-10 items-center">

            @auth
                <a href="{{ route("profile.edit") }}">profile</a>
                <form action="/logout" method="post">
                    @csrf
                    <button>Log out</button>
                </form>
            @endauth

            @guest
                <a href="/login">Log IN</a>
                <a href="/register" class="btn">REGISTER</a>
            @endguest

        </div>
    </div>
</nav>