<nav class="bg-gray-900 text-white">
    <div class="max-w-5xl mx-auto px-4 py-3 flex flex-col gap-3 md:flex-row md:items-center md:justify-between md:px-6">
        <a href="{{ url('/') }}" class="text-xl font-bold">Training Institute</a>

        <div class="flex flex-wrap items-center gap-2">
            @guest
                <a href="{{ route('register') }}"
                   class="px-3 py-2 rounded-md hover:bg-gray-700 {{ request()->routeIs('register') ? 'bg-gray-700 font-semibold' : '' }}">
                    Register
                </a>
                <a href="{{ route('login') }}"
                   class="px-3 py-2 rounded-md hover:bg-gray-700 {{ request()->routeIs('login') ? 'bg-gray-700 font-semibold' : '' }}">
                    Login
                </a>
            @endguest

            @auth
                <a href="{{ route('students.index') }}"
                   class="px-3 py-2 rounded-md hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'bg-gray-700 font-semibold' : '' }}">
                    Students
                </a>
                <a href="{{ route('courses.index') }}"
                   class="px-3 py-2 rounded-md hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'bg-gray-700 font-semibold' : '' }}">
                    Courses
                </a>

                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="px-3 py-2 rounded-md hover:bg-gray-700 cursor-pointer">Log Out</button>
                </form>
            @endauth
        </div>
    </div>
</nav>