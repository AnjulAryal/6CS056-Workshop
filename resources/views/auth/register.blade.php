<x-layouts.app title="Register">
    <div class="w-full max-w-md mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Register</h1>
        <form action="{{ route('register') }}" method="POST">
            @csrf
            <x-form-input name="name" label="Name" required autofocus />
            <x-form-input name="email" label="Email" type="email" required />
            <x-form-input name="password" label="Password" type="password" required />
            <x-form-input name="password_confirmation" label="Confirm Password" type="password" required />
            <div class="mt-6 flex flex-col gap-3">
                <button type="submit"
                    class="w-full px-4 py-2 rounded-md bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 cursor-pointer transition-colors">
                    Register
                </button>
                <a href="{{ route('login') }}" class="text-center text-sm text-blue-600 hover:text-blue-700 font-medium">
                    Already have an account? Login
                </a>
            </div>
        </form>
    </div>
</x-layouts.app>
