<?php

namespace App\Http\Controllers\Api;

use App\Models\Course;
use App\Models\Log;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = Course::with('enseignant')->get();
        return response()->json($courses);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'code_cours' => 'required|string|unique:courses',
            'enseignant_id' => 'required|exists:users,id'
        ]);

        $course = Course::create($data);

        Log::create([
            'user_id' => auth()->id(),
            'action' => 'Ajout de cours',
            'description' => 'Cours créé : '.$course->title,
        ]);

        return response()->json(['message' => 'Cours créé', 'course' => $course]);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
