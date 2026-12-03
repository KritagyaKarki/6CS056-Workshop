<nav>
    <a href="{{ url('/') }}">Training Institute</a>

    @guest

        <a href="{{ route('register') }}">Register</a>

        <a href="{{ route('login') }}">Login</a>

    @endguest

    @auth

        <a href="{{ route('courses.index') }}">Courses</a>

        <a href="{{ route('students.index') }}">Students</a>

        <span>Welcome, {{ Auth::user()->name }}</span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit">Logout</button>
        </form>

    @endauth
</nav>