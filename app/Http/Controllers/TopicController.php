<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use Illuminate\Http\Request;

class TopicController extends Controller
{
    // Helper untuk cek role ADMIN
    private function checkAdmin(Request $request)
    {
        $user = $request->user();
        if (!$user || $user->role !== 'ADMIN') {
            abort(403, 'Forbidden, only admin can access');
        }
    }

    public function index(Request $request)
    {
        $this->checkAdmin($request);
        return Topic::with('children')->get();
    }

    public function store(Request $request)
    {
        $this->checkAdmin($request);

        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'parent_id'   => 'nullable|exists:topics,id',
        ]);

        $topic = Topic::create($request->all());
        return response()->json($topic, 201);
    }

    public function show(Request $request, Topic $topic)
    {
        $this->checkAdmin($request);
        return $topic->load('children');
    }

    public function update(Request $request, Topic $topic)
    {
        $this->checkAdmin($request);

        $request->validate([
            'name'        => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'parent_id'   => 'nullable|exists:topics,id',
        ]);

        $topic->update($request->all());
        return response()->json($topic);
    }

    public function destroy(Request $request, Topic $topic)
    {
        $this->checkAdmin($request);

        $topic->delete();
        return response()->json(['message' => 'Topic deleted']);
    }
}
