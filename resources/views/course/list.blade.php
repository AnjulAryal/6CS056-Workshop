<x-layouts.app title="Courses">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="text-sm text-gray-600 mt-1">Browse, search, and manage training courses.</p>
        </div>
        <a href="{{ route('courses.create') }}"
            class="inline-flex items-center justify-center px-4 py-2 rounded-md bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 transition-colors">
            Create Course
        </a>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4 sm:p-6">
        <div class="mb-4">
            <label for="course-search" class="block text-sm font-medium text-gray-700 mb-1">Search Courses</label>
            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                class="w-full max-w-sm rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-xs focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none"
            >
        </div>

        <div id="course-error" class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" hidden></div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-left text-sm border-collapse">
                <thead class="bg-gray-50 border-b border-gray-200 text-xs font-semibold uppercase tracking-wider text-gray-600">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Duration</th>
                        <th class="px-4 py-3">Fee</th>
                        <th class="px-4 py-3">Difficulty</th>
                        <th class="px-4 py-3">Active</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" data-search-url="{{ route('courses.search') }}" class="divide-y divide-gray-200">
                    @forelse ($courses as $course)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $course->id }}</td>
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $course->duration }} weeks</td>
                            <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('courses.show', $course) }}"
                                        class="text-blue-600 hover:text-blue-800 font-medium">View</a>
                                    <a href="{{ route('courses.edit', $course) }}"
                                        class="text-gray-700 hover:text-gray-900 font-medium">Edit</a>
                                    <x-delete-form :action="route('courses.destroy', $course)" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('js/courses.js') }}"></script>
    @endpush
</x-layouts.app>
