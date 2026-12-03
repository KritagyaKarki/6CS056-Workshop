<x-layouts.app>

    <h1>Register</h1>

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p style="color: red;">{{ $error }}</p>
        @endforeach
    @endif

    <form method="POST" action="{{ route('register.store') }}">

        @csrf

        <div>
            <label for="name">Name</label>
            <input type="text" id="name" name="name"
                   value="{{ old('name') }}" required>
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email') }}" required>
        </div>

        <div>
            <label for="password">Password</label>
            <input type="password" id="password"
                   name="password" required>
        </div>

        <div>
            <label for="password_confirmation">
                Confirm Password
            </label>
            <input type="password" id="password_confirmation"
                   name="password_confirmation" required>
        </div>

        <button type="submit">Register</button>

    </form>

    <p>
        Already have an account?
        <a href="{{ route('login') }}">Login</a>
    </p>

</x-layouts.app>