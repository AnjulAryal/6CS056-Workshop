const searchInp = document.getElementById('student-search');
const studentTableBody = document.getElementById('student-table-body');
const studentError = document.getElementById('student-error');
const previousButton = document.getElementById('student-previous');
const nextButton = document.getElementById('student-next');
const pageLabel = document.getElementById('student-page');
const dataUrl = studentTableBody.dataset.url;

let currentStudentPage = 1;
let lastStudentPage = 1;
let studentController = null;
let searchTimeoutId;
const minimumLoadingMs = 700;

document.addEventListener('DOMContentLoaded', () => {
    loadStudents(1);
});

searchInp.addEventListener('input', () => {
    clearTimeout(searchTimeoutId);
    searchTimeoutId = setTimeout(() => {
        loadStudents(1);
    }, 400);
});

previousButton.addEventListener('click', () => {
    if (currentStudentPage > 1) {
        loadStudents(currentStudentPage - 1);
    }
});

nextButton.addEventListener('click', () => {
    if (currentStudentPage < lastStudentPage) {
        loadStudents(currentStudentPage + 1);
    }
});

async function loadStudents(page = 1) {
    if (studentController) {
        studentController.abort();
    }
    studentController = new AbortController();

    const searchValue = searchInp.value;
    const params = new URLSearchParams({
        search: searchValue,
        page: page,
    });

    hideError();
    showStudentLoading();
    const startedAt = Date.now();

    try {
        const response = await fetch(`${dataUrl}?${params}`, {
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            signal: studentController.signal,
        });

        if (!response.ok) {
            throw new Error(`Request failed with status ${response.status}`);
        }

        const data = await response.json();
        await waitForLoadingToBeVisible(startedAt, studentController.signal);

        renderTable(data);
        currentStudentPage = data.current_page;
        lastStudentPage = data.last_page;
        updateStudentPagination(currentStudentPage, lastStudentPage);
    } catch (error) {
        if (error.name === 'AbortError') {
            return;
        }
        showError('Could not load students. Please try again.');
        studentTableBody.innerHTML = `
            <tr>
                <td colspan="5">Could not load students. Please try again.</td>
            </tr>
        `;
    }
}

function showStudentLoading() {
    studentTableBody.innerHTML = `
        <tr class="loading-row">
            <td colspan="5">
                <span class="loading" role="status">
                    <span class="loading-spinner" aria-hidden="true"></span>
                    Loading students...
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

function renderTable(data) {
    studentTableBody.innerHTML = renderStudents(data);
}

function renderStudents(data) {
    if (data.students.length === 0) {
        return `
            <tr>
                <td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td>
            </tr>
        `;
    }

    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute('content') ?? '';

    return data.students
        .map(
            (student) => `
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 whitespace-nowrap text-gray-700">${escapeHtml(student.id)}</td>
                <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(student.name)}</td>
                <td class="px-4 py-3 text-gray-700">${escapeHtml(student.email)}</td>
                <td class="px-4 py-3 whitespace-nowrap text-gray-700">${escapeHtml(student.phone)}</td>
                <td class="px-4 py-3 whitespace-nowrap">
                    <div class="flex items-center gap-2">
                        <a href="/students/${student.id}" class="text-blue-600 hover:text-blue-800 font-medium">View</a>
                        <a href="/students/${student.id}/edit" class="text-gray-700 hover:text-gray-900 font-medium">Edit</a>
                        <form action="/students/${student.id}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-red-600 text-white hover:bg-red-700 cursor-pointer transition-colors">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
        `
        )
        .join('');
}

function updateStudentPagination(currentPage, lastPage) {
    previousButton.disabled = currentPage <= 1;
    nextButton.disabled = currentPage >= lastPage;
    pageLabel.textContent = `Page ${currentPage} of ${lastPage}`;
}

function escapeHtml(value) {
    const div = document.createElement('div');
    div.textContent = value ?? '';
    return div.innerHTML;
}

function showError(message) {
    studentError.textContent = message;
    studentError.hidden = false;
}

function hideError() {
    studentError.textContent = '';
    studentError.hidden = true;
}
