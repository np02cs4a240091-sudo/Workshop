<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex w-full max-w-7xl flex-col gap-3 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="text-lg font-semibold tracking-wide text-white">
            Training Institute
        </a>

        <div class="flex flex-wrap items-center gap-2">
            @guest
                <a href="{{ route('register') }}" class="rounded-md px-3 py-2 text-sm font-medium text-gray-200 hover:bg-gray-800 hover:text-white">
                    Register
                </a>
                <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'bg-blue-600 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium">
                    Login
                </a>
            @endguest

            @auth
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium">
                    Dashboard
                </a>
                <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'bg-blue-600 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium">
                    Courses
                </a>
                <a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.*') ? 'bg-blue-600 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium">
                    Students
                </a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="cursor-pointer rounded-md px-3 py-2 text-sm font-medium text-gray-200 hover:bg-gray-800 hover:text-white">
                        Log Out
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>
