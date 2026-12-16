<nav class="bg-gray-900 text-white px-4 py-4 flex flex-col gap-4 md:flex-row md:items-center md:justify-between md:px-8">

    <a href="{{ url('/') }}" class="text-xl font-bold">
        Training Institute
    </a>

    <div class="flex flex-wrap items-center gap-3">

        {{-- Shown only to logged-in users --}}
        @auth
            <a href="{{ route('courses.index') }}"
               class="px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-700 hover:text-white {{ request()->routeIs('courses.*') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">
                Courses
            </a>

            <a href="{{ route('students.index') }}"
               class="px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-700 hover:text-white {{ request()->routeIs('students.*') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">
                Students
            </a>

            <span class="text-sm text-gray-400">
                {{ auth()->user()->name }}

                @if (auth()->user()->isAdmin())
                    (Admin)
                @endif
            </span>

            {{-- Logout must be a POST form, not a link --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                        class="px-3 py-2 rounded-md text-sm font-medium text-gray-300 hover:bg-gray-700 hover:text-white cursor-pointer">
                    Log Out
                </button>
            </form>
        @endauth

        {{-- Shown only to visitors who are not logged in --}}
        @guest
            <a href="{{ route('register') }}"
               class="px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-700 hover:text-white {{ request()->routeIs('register') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">
                Register
            </a>

            <a href="{{ route('login') }}"
               class="px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-700 hover:text-white {{ request()->routeIs('login') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">
                Login
            </a>
        @endguest

    </div>
</nav>
