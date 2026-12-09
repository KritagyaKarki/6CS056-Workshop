<x-layouts.app title="Log In">
    <div style="max-width: 420px; margin: 40px auto;">
        <h1>Log In</h1>

        @if (session('success'))
            <div style="padding: 10px; margin-bottom: 15px; background: #d4edda; color: #155724; border-radius: 4px;">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ url('/login') }}">
            @csrf

            <div style="margin-bottom: 15px;">
                <label for="email">Email</label><br>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       required autofocus style="width: 100%; padding: 8px;">
                @error('email')
                    <div style="color: #c0392b; font-size: 0.9em;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 15px;">
                <label for="password">Password</label><br>
                <input type="password" id="password" name="password"
                       required style="width: 100%; padding: 8px;">
                @error('password')
                    <div style="color: #c0392b; font-size: 0.9em;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 15px;">
                <label>
                    <input type="checkbox" name="remember"> Remember me
                </label>
            </div>

            <button type="submit" style="padding: 10px 20px;">Log In</button>
        </form>

        <p style="margin-top: 15px;">
            Don't have an account? <a href="{{ url('/register') }}">Register</a>
        </p>
    </div>
</x-layouts.app>