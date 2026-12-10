<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Course\StoreCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    /**
     * Display a listing of courses.
     */
    public function index(Request $request)
    {
        $courses = $request->user()->role === 'admin'
            ? Course::latest()->get()
            : $request->user()->courses()->latest()->get();

        return CourseResource::collection($courses)
            ->additional(['message' => 'Courses retrieved successfully!']);
    }

    /**
     * Store a newly created course.
     */
    public function store(StoreCourseRequest $request)
    {
        $course = $request->user()->courses()->create($request->validated());

        return (new CourseResource($course))
            ->additional(['message' => 'Course created successfully!'])
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified course.
     */
    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return (new CourseResource($course))
            ->additional(['message' => 'Course retrieved successfully!']);
    }

    /**
     * Update the specified course.
     */
    public function update(
        UpdateCourseRequest $request,
        Course $course
    ) {
        Gate::authorize('manage-course', $course);

        $course->update($request->validated());

        return (new CourseResource($course->fresh()))
            ->additional(['message' => 'Course updated successfully!']);
    }

    /**
     * Remove the specified course.
     */
    public function destroy(Course $course): JsonResponse
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return response()->json([
            'message' => 'Course deleted successfully!',
        ], 200);
    }
}
