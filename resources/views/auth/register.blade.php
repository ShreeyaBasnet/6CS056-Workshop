<x-layouts.app title="Register">
    <div class="w-full max-w-md mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6 md:p-8">
        <h1 class="text-2xl font-bold text-center mb-6">Register</h1>

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <x-form-input name="name" label="Name" required autofocus />
            <x-form-input name="email" label="Email" type="email" required />
            <x-form-input name="password" label="Password" type="password" required />
            <x-form-input name="password_confirmation" label="Confirm Password" type="password" required />

            <button type="submit"
                    class="w-full mt-2 bg-blue-600 text-white px-4 py-2 rounded-md cursor-pointer hover:bg-blue-700">Register</button>

            <p class="mt-4 text-center text-sm text-gray-500">
                <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Already have an account? Log in</a>
            </p>
        </form>
    </div>
</x-layouts.app>