<x-layouts.app title="Log In">
    <div class="w-full max-w-md mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6 md:p-8">
        <h1 class="text-2xl font-bold text-center mb-6">Log In</h1>

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <x-form-input name="email" label="Email" type="email" required autofocus />
            <x-form-input name="password" label="Password" type="password" required />

            <button type="submit"
                    class="w-full mt-2 bg-blue-600 text-white px-4 py-2 rounded-md cursor-pointer hover:bg-blue-700">Log In</button>

            <p class="mt-4 text-center text-sm text-gray-500">
                <a href="{{ route('register') }}" class="text-blue-600 hover:underline">Need an account? Register</a>
            </p>
        </form>
    </div>
</x-layouts.app>