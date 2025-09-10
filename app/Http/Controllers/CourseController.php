<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // 📌 PUBLIC endpoint: semua orang bisa lihat daftar course
    public function publicIndex()
    {
        return Course::with(['topic', 'language', 'creator'])->get();
    }

    // 📌 PUBLIC endpoint: detail course
    public function publicShow(Course $course)
    {
        return $course->load(['topic', 'language', 'creator']);
    }

    // Helper cek role ADMIN
    private function checkAdmin(Request $request)
    {
        $user = $request->user();
        if (!$user || $user->role !== 'ADMIN') {
            abort(403, 'Forbidden, only admin can access');
        }
    }

    // 📌 ADMIN endpoint: semua course
    public function index(Request $request)
    {
        $this->checkAdmin($request);
        return Course::with(['topic', 'language', 'creator'])->get();
    }

    // 📌 ADMIN endpoint: create course
    public function store(Request $request)
    {
        $this->checkAdmin($request);

        $request->validate([
            'topic_id'          => 'required|exists:topics,id',
            'language_id'       => 'required|exists:languages,id',
            'created_by_id'     => 'required|exists:users,id',
            'title'             => 'required|string|max:255',
            'description'       => 'required|string',
            'short_description' => 'required|string|max:255',
            'price'             => 'required|numeric',
            'discount_rate'     => 'required|numeric',
            'thumbnail_url'     => 'required|string',
            'level'             => 'required|in:ALL LEVEL,BEGINNER,INTERMEDIATE,ADVANCE',
        ]);

        $course = Course::create($request->all());
        return response()->json($course, 201);
    }

    // 📌 ADMIN endpoint: show course detail
    public function show(Request $request, Course $course)
    {
        $this->checkAdmin($request);
        return $course->load(['topic', 'language', 'creator']);
    }

    // 📌 ADMIN endpoint: update course
    public function update(Request $request, Course $course)
    {
        $this->checkAdmin($request);

        $request->validate([
            'topic_id'          => 'sometimes|exists:topics,id',
            'language_id'       => 'sometimes|exists:languages,id',
            'created_by_id'     => 'sometimes|exists:users,id',
            'title'             => 'sometimes|string|max:255',
            'description'       => 'sometimes|string',
            'short_description' => 'sometimes|string|max:255',
            'price'             => 'sometimes|numeric',
            'discount_rate'     => 'sometimes|numeric',
            'thumbnail_url'     => 'sometimes|string',
            'level'             => 'sometimes|in:ALL LEVEL,BEGINNER,INTERMEDIATE,ADVANCE',
        ]);

        $course->update($request->all());
        return response()->json($course);
    }

    // 📌 ADMIN endpoint: delete course
    public function destroy(Request $request, Course $course)
    {
        $this->checkAdmin($request);
        $course->delete();
        return response()->json(['message' => 'Course deleted']);
    }
}
