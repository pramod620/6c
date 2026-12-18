
<nav class="bg-slate-900 text-white shadow-lg">
    <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">

        <a href="{{ url('/') }}"
           class="text-xl font-bold tracking-wide text-white">
            Training Institute
        </a>

        <div class="flex flex-wrap items-center gap-4 text-sm font-medium">

            @guest
                <a href="{{ route('register') }}"
                   class="rounded-lg px-3 py-2 transition hover:bg-slate-700">
                    Register
                </a>

                <a href="{{ route('login') }}"
                   class="rounded-lg bg-blue-600 px-4 py-2 transition hover:bg-blue-700">
                    Login
                </a>
            @endguest

            @auth
                <a href="{{ route('courses.index') }}"
                   class="rounded-lg px-3 py-2 transition hover:bg-slate-700">
                    Courses
                </a>

                <a href="{{ route('students.index') }}"
                   class="rounded-lg px-3 py-2 transition hover:bg-slate-700">
                    Students
                </a>

                <form action="{{ route('logout') }}"
                      method="POST">
                    @csrf

                    <button type="submit"
                            class="rounded-lg bg-red-600 px-4 py-2 transition hover:bg-red-700">
                        Logout
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>
