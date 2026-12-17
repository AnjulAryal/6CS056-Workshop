<x-layouts.app title="Create Student">
    <div class="w-full max-w-2xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Create Student</h1>
        <form action="{{ route('students.store') }}" method="POST">
            @csrf
            <x-students.form :student="new \App\Models\Student()" />
            <div class="mt-6 flex flex-wrap items-center gap-3">
                <button type="submit"
                    class="px-4 py-2 rounded-md bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 cursor-pointer transition-colors">
                    Create Student
                </button>
                <a href="{{ route('students.index') }}"
                    class="px-4 py-2 rounded-md border border-gray-300 bg-white text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-layouts.app>
