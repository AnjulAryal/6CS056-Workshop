<x-layouts.app title="Home">
    <h1>Welcome to Training Institute</h1>
    <p>Manage courses and students in one place.</p>
    @auth
        <p>
            <a href="{{ route('courses.index') }}" class="btn">View Courses</a>
            <a href="{{ route('students.index') }}" class="btn">View Students</a>
        </p>
    @else
        <p>
            <a href="{{ route('login') }}" class="btn">Login</a>
            <a href="{{ route('register') }}" class="btn">Register</a>
        </p>
    @endauth
</x-layouts.app>
