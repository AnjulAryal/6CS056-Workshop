<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(): View
    {
        return view('student.list');
    }

    public function data(Request $request): JsonResponse
    {
        $search = $request->string('search')->trim()->toString();
        $perPage = 10;

        $query = Student::query();

        if ($search !== '') {
            $query->where('name', 'like', "%{$search}%");
        }

        $total = $query->count();
        $lastPage = max(1, (int) ceil($total / $perPage));
        $currentPage = min(max(1, $request->integer('page', 1)), $lastPage);

        $students = $query
            ->latest()
            ->skip(($currentPage - 1) * $perPage)
            ->take($perPage)
            ->get();

        return response()->json([
            'students' => $students,
            'current_page' => $currentPage,
            'last_page' => $lastPage,
        ]);
    }

    public function create(): View
    {
        return view('student.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $student = Student::create($request->validate($this->rules()));

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    public function show(Student $student): View
    {
        return view('student.detail', ['student' => $student]);
    }

    public function edit(Student $student): View
    {
        return view('student.edit', ['student' => $student]);
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $student->update($request->validate($this->rules($student)));

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(?Student $student = null): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students')->ignore($student?->id),
            ],
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ];
    }
}
