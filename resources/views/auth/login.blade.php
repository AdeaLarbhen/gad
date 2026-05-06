<x-guest-layout>

<div class="w-full max-w-sm bg-white p-6 border border-gray-200 rounded-xl shadow-sm">

    <!-- Title -->
    <div class="mb-6 text-center">
        <h5 class="text-xl font-semibold text-gray-800">
            Sign in to our platform
        </h5>
        <p class="text-sm text-gray-500 mt-1">
            MSWD GAD System Login
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div class="mb-4">
            <label for="email" class="block mb-2 text-sm font-medium text-gray-700">
                Your email
            </label>

            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="example@company.com"
                class="bg-gray-50 border border-gray-300 text-gray-800 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full px-3 py-2.5 shadow-sm"
            />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mb-4">
            <label for="password" class="block mb-2 text-sm font-medium text-gray-700">
                Your password
            </label>

            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="•••••••••"
                class="bg-gray-50 border border-gray-300 text-gray-800 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full px-3 py-2.5 shadow-sm"
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember + Forgot -->
        <div class="flex items-center my-5">
            <div class="flex items-center">
                <input
                    id="remember_me"
                    name="remember"
                    type="checkbox"
                    class="w-4 h-4 text-blue-700 border-gray-300 rounded focus:ring-blue-600"
                />
                <label for="remember_me" class="ms-2 text-sm text-gray-700">
                    Remember me
                </label>
            </div>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                   class="ms-auto text-sm text-blue-600 hover:underline">
                    Lost Password?
                </a>
            @endif
        </div>

        <!-- Submit -->
        <button
            type="submit"
            class="w-full text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2.5 transition"
        >
            Login to your account
        </button>

        <!-- Register -->
        @if (Route::has('register'))
        <div class="text-sm text-center mt-4 text-gray-600">
            Not registered?
            <a href="{{ route('register') }}" class="text-blue-600 hover:underline">
                Create account
            </a>
        </div>
        @endif

    </form>
</div>

</x-guest-layout>