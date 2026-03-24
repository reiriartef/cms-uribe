<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    public function index(): JsonResponse
    {
        $teachers = Teacher::with(['user', 'subjects'])->get()->map(fn ($t) => $this->format($t));

        return response()->json($teachers);
    }

    public function show(Teacher $teacher): JsonResponse
    {
        $teacher->load(['user', 'subjects']);

        return response()->json($this->format($teacher));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'   => ['required', 'string', 'max:255'],
            'email'  => ['required', 'email', 'max:255', 'unique:users'],
            'phone'  => ['nullable', 'string', 'max:20'],
            'status' => ['sometimes', 'in:activo,inactivo'],
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make('password'),
            'role'     => 'teacher',
        ]);

        $teacher = Teacher::create([
            'user_id' => $user->id,
            'phone'   => $data['phone'] ?? null,
            'status'  => $data['status'] ?? 'activo',
        ]);

        $teacher->load(['user', 'subjects']);

        return response()->json($this->format($teacher), 201);
    }

    public function update(Request $request, Teacher $teacher): JsonResponse
    {
        $data = $request->validate([
            'name'   => ['sometimes', 'string', 'max:255'],
            'email'  => ['sometimes', 'email', 'max:255', 'unique:users,email,' . $teacher->user_id],
            'phone'  => ['nullable', 'string', 'max:20'],
            'status' => ['sometimes', 'in:activo,inactivo'],
        ]);

        if (isset($data['name']) || isset($data['email'])) {
            $teacher->user->update(array_filter([
                'name'  => $data['name'] ?? null,
                'email' => $data['email'] ?? null,
            ]));
        }

        $teacher->update(array_filter([
            'phone'  => $data['phone'] ?? null,
            'status' => $data['status'] ?? null,
        ]));

        $teacher->load(['user', 'subjects']);

        return response()->json($this->format($teacher));
    }

    public function destroy(Teacher $teacher): JsonResponse
    {
        $teacher->user->delete();

        return response()->json(['message' => 'Profesor eliminado.']);
    }

    private function format(Teacher $teacher): array
    {
        return [
            'id'         => $teacher->id,
            'name'       => $teacher->user->name,
            'email'      => $teacher->user->email,
            'phone'      => $teacher->phone,
            'status'     => $teacher->status,
            'subjectIds' => $teacher->subjects->pluck('id')->values(),
        ];
    }
}
