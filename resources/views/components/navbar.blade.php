<nav class="bg-gray-900 text-white shadow-sm">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <a href="{{ url('/') }}" class="text-lg font-bold tracking-tight text-white hover:text-gray-200 transition-colors">
            Training Institute
        </a>
        <div class="flex flex-wrap items-center gap-2 sm:gap-3">
            @auth
                <a href="{{ route('courses.index') }}"
                    class="px-3 py-1.5 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('courses.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Courses
                </a>
                <a href="{{ route('students.index') }}"
                    class="px-3 py-1.5 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('students.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Students
                </a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                        class="px-3 py-1.5 rounded-md text-sm font-medium border border-gray-600 text-gray-200 hover:bg-gray-800 hover:text-white cursor-pointer transition-colors">
                        Log Out
                    </button>
                </form>
            @endauth

            @guest
                <a href="{{ route('register') }}"
                    class="px-3 py-1.5 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('register') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Register
                </a>
                <a href="{{ route('login') }}"
                    class="px-3 py-1.5 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('login') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Login
                </a>
            @endguest
        </div>
    </div>
</nav>
