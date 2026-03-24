<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index(): JsonResponse
    {
        $subjects = Subject::with('teacher.user')->get()->map(fn ($s) => $this->format($s));

        return response()->json($subjects);
    }

    public function show(Subject $subject): JsonResponse
    {
        $subject->load('teacher.user');

        return response()->json($this->format($subject));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'code'       => ['required', 'string', 'max:20', 'unique:subjects'],
            'year'       => ['required', 'string', 'max:20'],
            'section'    => ['required', 'string', 'max:5'],
            'teacher_id' => ['nullable', 'exists:teachers,id'],
        ]);

        $subject = Subject::create($data);
        $subject->load('teacher.user');

        return response()->json($this->format($subject), 201);
    }

    public function update(Request $request, Subject $subject): JsonResponse
    {
        $data = $request->validate([
            'name'       => ['sometimes', 'string', 'max:255'],
            'code'       => ['sometimes', 'string', 'max:20', 'unique:subjects,code,' . $subject->id],
            'year'       => ['sometimes', 'string', 'max:20'],
            'section'    => ['sometimes', 'string', 'max:5'],
            'teacher_id' => ['nullable', 'exists:teachers,id'],
        ]);

        $subject->update($data);
        $subject->load('teacher.user');

        return response()->json($this->format($subject));
    }

    public function destroy(Subject $subject): JsonResponse
    {
        $subject->delete();

        return response()->json(['message' => 'Materia eliminada.']);
    }

    private function format(Subject $subject): array
    {
        return [
            'id'      => $subject->id,
            'name'    => $subject->name,
            'code'    => $subject->code,
            'year'    => $subject->year,
            'section' => $subject->section,
            'teacher' => $subject->teacher ? [
                'id'   => $subject->teacher->id,
                'name' => $subject->teacher->user->name,
            ] : null,
        ];
    }
}
