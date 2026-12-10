<x-layouts.app title="Login">

    <div class="max-w-md mx-auto mt-10">

        <h1 class="text-2xl font-bold mb-5">
            Login
        </h1>

        <form action="/login" method="POST">

            @csrf

            <div class="mb-4">
                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="border p-2 w-full"
                    required
                >

                @error('email')
                    <p class="text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    class="border p-2 w-full"
                    required
                >

                @error('password')
                    <p class="text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <button
                type="submit"
                class="bg-blue-500 text-white p-2 rounded"
            >
                Login
            </button>

        </form>

        <p class="mt-4">
            Don't have an account?
            <a href="/register" class="text-blue-500">Register</a>
        </p>

    </div>

</x-layouts.app>