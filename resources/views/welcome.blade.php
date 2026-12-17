<x-layouts.app title="Home">
    <div class="w-full max-w-2xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8 text-center">
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-3">Welcome to Training Institute</h1>
        <p class="text-gray-600 mb-6">Manage courses and students in one place.</p>
        <div class="flex flex-wrap items-center justify-center gap-3">
            @auth
                <a href="{{ route('courses.index') }}"
                    class="px-4 py-2 rounded-md bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 transition-colors">
                    View Courses
                </a>
                <a href="{{ route('students.index') }}"
                    class="px-4 py-2 rounded-md border border-gray-300 bg-white text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">
                    View Students
                </a>
            @else
                <a href="{{ route('login') }}"
                    class="px-4 py-2 rounded-md bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 transition-colors">
                    Login
                </a>
                <a href="{{ route('register') }}"
                    class="px-4 py-2 rounded-md border border-gray-300 bg-white text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">
                    Register
                </a>
            @endauth
        </div>
    </div>
</x-layouts.app>
