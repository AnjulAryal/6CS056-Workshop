const searchInp = document.getElementById('course-search');
const courseResults = document.getElementById('course-results');
const courseError = document.getElementById('course-error');
const searchUrl = courseResults.dataset.searchUrl;

let searchTimeoutId;
let controller = null;
const minimumLoadingMs = 700;

searchInp.addEventListener('input', () => {
    clearTimeout(searchTimeoutId);
    searchTimeoutId = setTimeout(searchCourses, 400);
});

async function searchCourses() {
    if (controller) {
        controller.abort();
    }
    controller = new AbortController();

    const searchValue = searchInp.value;
    const params = new URLSearchParams({
        search: searchValue,
    });

    hideError();
    showCourseLoading();
    const startedAt = Date.now();

    try {
        const response = await fetch(`${searchUrl}?${params}`, {
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            signal: controller.signal,
        });

        if (!response.ok) {
            throw new Error(`Request failed with status ${response.status}`);
        }

        const data = await response.json();
        await waitForLoadingToBeVisible(startedAt, controller.signal);
        renderTable(data);
    } catch (error) {
        if (error.name === 'AbortError') {
            return;
        }
        showError('Could not load courses. Please try again.');
    }
}

function showCourseLoading() {
    courseResults.innerHTML = `
        <tr class="loading-row">
            <td colspan="7">
                <span class="loading" role="status">
                    <span class="loading-spinner" aria-hidden="true"></span>
                    Loading courses...
                </span>
            </td>
        </tr>
    `;
}

function waitForLoadingToBeVisible(startedAt, signal) {
    const remaining = minimumLoadingMs - (Date.now() - startedAt);

    if (remaining <= 0) {
        return Promise.resolve();
    }

    return new Promise((resolve, reject) => {
        const timer = setTimeout(resolve, remaining);
        signal.addEventListener('abort', () => {
            clearTimeout(timer);
            reject(new DOMException('The operation was aborted.', 'AbortError'));
        }, { once: true });
    });
}

function renderTable(courses) {
    if (courses.length === 0) {
        courseResults.innerHTML = `
            <tr>
                <td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
            </tr>
        `;
        return;
    }

    courseResults.innerHTML = courses.map(buildTableRow).join('');
}

function buildTableRow(course) {
    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute('content') ?? '';

    return `
        <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 whitespace-nowrap text-gray-700">${escapeHtml(course.id)}</td>
            <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(course.name)}</td>
            <td class="px-4 py-3 whitespace-nowrap text-gray-700">${escapeHtml(course.duration)} weeks</td>
            <td class="px-4 py-3 whitespace-nowrap text-gray-700">${Number(course.fee).toFixed(2)}</td>
            <td class="px-4 py-3 whitespace-nowrap text-gray-700">${escapeHtml(course.difficulty)}</td>
            <td class="px-4 py-3 whitespace-nowrap text-gray-700">${course.is_active ? 'Yes' : 'No'}</td>
            <td class="px-4 py-3 whitespace-nowrap">
                <div class="flex items-center gap-2">
                    <a href="/courses/${course.id}" class="text-blue-600 hover:text-blue-800 font-medium">View</a>
                    <a href="/courses/${course.id}/edit" class="text-gray-700 hover:text-gray-900 font-medium">Edit</a>
                    <form action="/courses/${course.id}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                        <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-red-600 text-white hover:bg-red-700 cursor-pointer transition-colors">Delete</button>
                    </form>
                </div>
            </td>
        </tr>
    `;
}

function escapeHtml(value) {
    const div = document.createElement('div');
    div.textContent = value ?? '';
    return div.innerHTML;
}

function showError(message) {
    courseError.textContent = message;
    courseError.hidden = false;
}

function hideError() {
    courseError.textContent = '';
    courseError.hidden = true;
}
