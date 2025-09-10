<?php

namespace App\Http\Controllers;

use App\Models\Language;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    // Helper cek role ADMIN
    private function checkAdmin(Request $request)
    {
        $user = $request->user();
        if (!$user || $user->role !== 'ADMIN') {
            abort(403, 'Forbidden, only admin can access');
        }
    }

    // 📌 ADMIN endpoint: daftar semua bahasa
    public function index(Request $request)
    {
        $this->checkAdmin($request);
        return Language::all();
    }

    // 📌 ADMIN endpoint: create language
    public function store(Request $request)
    {
        $this->checkAdmin($request);

        $request->validate(['name' => 'required|string|max:255']);
        $language = Language::create($request->all());
        return response()->json($language, 201);
    }

    // 📌 ADMIN endpoint: detail language
    public function show(Request $request, Language $language)
    {
        $this->checkAdmin($request);
        return $language;
    }

    // 📌 ADMIN endpoint: update language
    public function update(Request $request, Language $language)
    {
        $this->checkAdmin($request);

        $request->validate(['name' => 'required|string|max:255']);
        $language->update($request->all());
        return response()->json($language);
    }

    // 📌 ADMIN endpoint: delete language
    public function destroy(Request $request, Language $language)
    {
        $this->checkAdmin($request);

        $language->delete();
        return response()->json(['message' => 'Language deleted']);
    }
}
