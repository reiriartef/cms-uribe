<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(): JsonResponse
    {
        $students = Student::with('subjects')->get()->map(fn ($s) => $this->formatStudent($s));

        return response()->json($students);
    }

    public function show(Student $student): JsonResponse
    {
        $student->load('subjects');

        return response()->json($this->formatStudent($student));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'cedula'      => ['required', 'string', 'max:20', 'unique:students'],
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['nullable', 'email', 'max:255'],
            'year'        => ['required', 'string', 'max:20'],
            'section'     => ['required', 'string', 'max:5'],
            'study_hours' => ['nullable', 'numeric', 'min:0'],
        ]);

        $student = Student::create($data);
        $student->load('subjects');

        return response()->json($this->formatStudent($student), 201);
    }

    public function update(Request $request, Student $student): JsonResponse
    {
        $data = $request->validate([
            'cedula'      => ['sometimes', 'string', 'max:20', 'unique:students,cedula,' . $student->id],
            'name'        => ['sometimes', 'string', 'max:255'],
            'email'       => ['nullable', 'email', 'max:255'],
            'year'        => ['sometimes', 'string', 'max:20'],
            'section'     => ['sometimes', 'string', 'max:5'],
            'study_hours' => ['nullable', 'numeric', 'min:0'],
        ]);

        $student->update($data);
        $student->load('subjects');

        return response()->json($this->formatStudent($student));
    }

    public function destroy(Student $student): JsonResponse
    {
        $student->delete();

        return response()->json(['message' => 'Estudiante eliminado.']);
    }

    /**
     * Enroll a student in a subject.
     */
    public function enroll(Request $request, Student $student): JsonResponse
    {
        $data = $request->validate([
            'subject_id' => ['required', 'exists:subjects,id'],
        ]);

        if ($student->subjects()->where('subject_id', $data['subject_id'])->exists()) {
            return response()->json(['message' => 'El estudiante ya está inscrito en esta materia.'], 422);
        }

        $student->subjects()->attach($data['subject_id'], [
            'grade1'     => null,
            'grade2'     => null,
            'grade3'     => null,
            'attendance' => 80,
        ]);

        $student->load('subjects');

        return response()->json($this->formatStudent($student));
    }

    /**
     * Unenroll a student from a subject.
     */
    public function unenroll(Student $student, int $subjectId): JsonResponse
    {
        $student->subjects()->detach($subjectId);
        $student->load('subjects');

        return response()->json($this->formatStudent($student));
    }

    /**
     * Update grades/attendance for a student in a subject.
     */
    public function updateGrades(Request $request, Student $student, int $subjectId): JsonResponse
    {
        $data = $request->validate([
            'grade1'     => ['nullable', 'numeric', 'min:0', 'max:20'],
            'grade2'     => ['nullable', 'numeric', 'min:0', 'max:20'],
            'grade3'     => ['nullable', 'numeric', 'min:0', 'max:20'],
            'attendance' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        $student->subjects()->updateExistingPivot($subjectId, $data);
        $student->load('subjects');

        return response()->json($this->formatStudent($student));
    }

    /**
     * Format a student model with computed attributes for the frontend.
     */
    private function formatStudent(Student $student): array
    {
        return [
            'id'             => $student->id,
            'cedula'         => $student->cedula,
            'name'           => $student->name,
            'email'          => $student->email,
            'year'           => $student->year,
            'section'        => $student->section,
            'studyHours'     => (float) $student->study_hours,
            'average'        => $student->average,
            'attendance'     => $student->attendance,
            'predictedFinal' => $student->predicted_final,
            'riskLevel'      => $student->risk_level,
            'subjects'       => $student->subjects->map(fn ($sub) => [
                'subjectId'  => $sub->id,
                'grade1'     => $sub->pivot->grade1 !== null ? (float) $sub->pivot->grade1 : null,
                'grade2'     => $sub->pivot->grade2 !== null ? (float) $sub->pivot->grade2 : null,
                'grade3'     => $sub->pivot->grade3 !== null ? (float) $sub->pivot->grade3 : null,
                'attendance' => (float) $sub->pivot->attendance,
            ])->values(),
        ];
    }
}
