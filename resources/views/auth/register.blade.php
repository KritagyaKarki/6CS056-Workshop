<x-layouts.app title="Register">

    <div class="max-w-md mx-auto mt-10">

        <h1 class="text-2xl font-bold mb-5">
            Register
        </h1>

        <form action="/register" method="POST">

            @csrf

            <div class="mb-4">
                <label>Name</label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    class="border p-2 w-full"
                    required
                >

                @error('name')
                    <p class="text-red-500">{{ $message }}</p>
                @enderror
            </div>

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

            <div class="mb-4">
                <label>Confirm Password</label>

                <input
                    type="password"
                    name="password_confirmation"
                    class="border p-2 w-full"
                    required
                >
            </div>

            <button
                type="submit"
                class="bg-blue-500 text-white p-2 rounded"
            >
                Register
            </button>

        </form>

        <p class="mt-4">
            Already have an account?
            <a href="/login" class="text-blue-500">Login</a>
        </p>

    </div>

</x-layouts.app>