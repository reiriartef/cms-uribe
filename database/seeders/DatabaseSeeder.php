<?php

namespace Database\Seeders;

use App\Models\Alert;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ---- Admin user ----
        User::create([
            'name'     => 'Administrador',
            'email'    => 'admin@sige.edu',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // ---- Teachers (users + teacher profiles) ----
        $teachersData = [
            ['name' => 'Prof. María González',  'email' => 'maria.gonzalez@instituto.edu',  'phone' => '0414-555-0001'],
            ['name' => 'Prof. Carlos Mendoza',  'email' => 'carlos.mendoza@instituto.edu',  'phone' => '0414-555-0002'],
            ['name' => 'Prof. Ana Beltrán',     'email' => 'ana.beltran@instituto.edu',     'phone' => '0414-555-0003'],
            ['name' => 'Prof. Luis Paredes',    'email' => 'luis.paredes@instituto.edu',    'phone' => '0414-555-0004'],
            ['name' => 'Prof. Rosa Díaz',       'email' => 'rosa.diaz@instituto.edu',       'phone' => '0414-555-0005', 'status' => 'inactivo'],
        ];

        $teachers = [];
        foreach ($teachersData as $td) {
            $user = User::create([
                'name'     => $td['name'],
                'email'    => $td['email'],
                'password' => Hash::make('password'),
                'role'     => 'teacher',
            ]);
            $teachers[] = Teacher::create([
                'user_id' => $user->id,
                'phone'   => $td['phone'],
                'status'  => $td['status'] ?? 'activo',
            ]);
        }

        // ---- Subjects ----
        $subjectsData = [
            ['name' => 'Matemáticas',         'code' => 'MAT-301', 'year' => '3er Año', 'section' => 'A', 'teacher_idx' => 0],
            ['name' => 'Física',               'code' => 'FIS-301', 'year' => '3er Año', 'section' => 'A', 'teacher_idx' => 0],
            ['name' => 'Química',              'code' => 'QUI-201', 'year' => '2do Año', 'section' => 'B', 'teacher_idx' => 1],
            ['name' => 'Lengua y Literatura',  'code' => 'LEN-101', 'year' => '1er Año', 'section' => 'A', 'teacher_idx' => 2],
            ['name' => 'Historia',             'code' => 'HIS-201', 'year' => '2do Año', 'section' => 'A', 'teacher_idx' => 3],
        ];

        $subjects = [];
        foreach ($subjectsData as $sd) {
            $subjects[] = Subject::create([
                'name'       => $sd['name'],
                'code'       => $sd['code'],
                'year'       => $sd['year'],
                'section'    => $sd['section'],
                'teacher_id' => $teachers[$sd['teacher_idx']]->id,
            ]);
        }

        // ---- Students ----
        $studentsData = [
            [
                'cedula' => 'V-28.123.456', 'name' => 'Carlos Pérez',       'email' => 'carlos.perez@correo.com',
                'year' => '3er Año', 'section' => 'A', 'study_hours' => 12,
                'enrollments' => [
                    ['subject_idx' => 0, 'grade1' => 17, 'grade2' => 16, 'grade3' => 17, 'attendance' => 95],
                    ['subject_idx' => 1, 'grade1' => 15, 'grade2' => 16, 'grade3' => null, 'attendance' => 90],
                ],
            ],
            [
                'cedula' => 'V-29.234.567', 'name' => 'Ana Rodríguez',      'email' => 'ana.rodriguez@correo.com',
                'year' => '3er Año', 'section' => 'A', 'study_hours' => 7,
                'enrollments' => [
                    ['subject_idx' => 0, 'grade1' => 12, 'grade2' => 11, 'grade3' => 13, 'attendance' => 80],
                    ['subject_idx' => 1, 'grade1' => 13, 'grade2' => 12, 'grade3' => null, 'attendance' => 75],
                ],
            ],
            [
                'cedula' => 'V-28.345.678', 'name' => 'Luis Martínez',      'email' => 'luis.martinez@correo.com',
                'year' => '3er Año', 'section' => 'A', 'study_hours' => 3,
                'enrollments' => [
                    ['subject_idx' => 0, 'grade1' => 8, 'grade2' => 7, 'grade3' => 9, 'attendance' => 50],
                    ['subject_idx' => 1, 'grade1' => 9, 'grade2' => 8, 'grade3' => null, 'attendance' => 60],
                ],
            ],
            [
                'cedula' => 'V-29.456.789', 'name' => 'María Fernández',    'email' => 'maria.fernandez@correo.com',
                'year' => '2do Año', 'section' => 'B', 'study_hours' => 10,
                'enrollments' => [
                    ['subject_idx' => 2, 'grade1' => 15, 'grade2' => 16, 'grade3' => 14, 'attendance' => 88],
                    ['subject_idx' => 4, 'grade1' => 14, 'grade2' => 15, 'grade3' => null, 'attendance' => 88],
                ],
            ],
            [
                'cedula' => 'V-28.567.890', 'name' => 'José García',        'email' => 'jose.garcia@correo.com',
                'year' => '2do Año', 'section' => 'A', 'study_hours' => 4,
                'enrollments' => [
                    ['subject_idx' => 4, 'grade1' => 10, 'grade2' => 9, 'grade3' => 10, 'attendance' => 65],
                ],
            ],
            [
                'cedula' => 'V-29.678.901', 'name' => 'Valentina López',    'email' => 'valentina.lopez@correo.com',
                'year' => '1er Año', 'section' => 'A', 'study_hours' => 15,
                'enrollments' => [
                    ['subject_idx' => 3, 'grade1' => 18, 'grade2' => 19, 'grade3' => 18, 'attendance' => 95],
                ],
            ],
            [
                'cedula' => 'V-28.789.012', 'name' => 'Diego Ramírez',      'email' => 'diego.ramirez@correo.com',
                'year' => '3er Año', 'section' => 'A', 'study_hours' => 6,
                'enrollments' => [
                    ['subject_idx' => 0, 'grade1' => 11, 'grade2' => 10, 'grade3' => 12, 'attendance' => 70],
                    ['subject_idx' => 1, 'grade1' => 12, 'grade2' => 10, 'grade3' => null, 'attendance' => 74],
                ],
            ],
            [
                'cedula' => 'V-29.890.123', 'name' => 'Camila Torres',      'email' => 'camila.torres@correo.com',
                'year' => '2do Año', 'section' => 'B', 'study_hours' => 9,
                'enrollments' => [
                    ['subject_idx' => 2, 'grade1' => 14, 'grade2' => 13, 'grade3' => 15, 'attendance' => 82],
                ],
            ],
            [
                'cedula' => 'V-28.901.234', 'name' => 'Andrés Morales',     'email' => 'andres.morales@correo.com',
                'year' => '1er Año', 'section' => 'A', 'study_hours' => 3,
                'enrollments' => [
                    ['subject_idx' => 3, 'grade1' => 9, 'grade2' => 8, 'grade3' => 10, 'attendance' => 60],
                ],
            ],
            [
                'cedula' => 'V-29.012.345', 'name' => 'Sofía Herrera',      'email' => 'sofia.herrera@correo.com',
                'year' => '3er Año', 'section' => 'A', 'study_hours' => 13,
                'enrollments' => [
                    ['subject_idx' => 0, 'grade1' => 17, 'grade2' => 18, 'grade3' => 16, 'attendance' => 92],
                    ['subject_idx' => 1, 'grade1' => 16, 'grade2' => 17, 'grade3' => null, 'attendance' => 88],
                ],
            ],
        ];

        foreach ($studentsData as $sd) {
            $student = Student::create([
                'cedula'      => $sd['cedula'],
                'name'        => $sd['name'],
                'email'       => $sd['email'],
                'year'        => $sd['year'],
                'section'     => $sd['section'],
                'study_hours' => $sd['study_hours'],
            ]);

            foreach ($sd['enrollments'] as $enr) {
                $student->subjects()->attach($subjects[$enr['subject_idx']]->id, [
                    'grade1'     => $enr['grade1'],
                    'grade2'     => $enr['grade2'],
                    'grade3'     => $enr['grade3'],
                    'attendance' => $enr['attendance'],
                ]);
            }
        }

        // ---- Alerts ----
        $luis    = Student::where('cedula', 'V-28.345.678')->first();
        $jose    = Student::where('cedula', 'V-28.567.890')->first();
        $andres  = Student::where('cedula', 'V-28.901.234')->first();
        $ana     = Student::where('cedula', 'V-29.234.567')->first();
        $diego   = Student::where('cedula', 'V-28.789.012')->first();

        $alertsData = [
            ['student_id' => $luis->id,   'type' => 'danger',  'message' => 'Predicción de nota final: 6.5 — por debajo del mínimo aprobatorio (10).'],
            ['student_id' => $jose->id,   'type' => 'danger',  'message' => 'Asistencia al 65% e inasistencias superiores al 20%.'],
            ['student_id' => $andres->id, 'type' => 'danger',  'message' => 'Predicción de nota final: 7.8 — riesgo alto de reprobación.'],
            ['student_id' => $ana->id,    'type' => 'warning', 'message' => 'Tendencia descendente en calificaciones durante los últimos 2 meses.'],
            ['student_id' => $diego->id,  'type' => 'warning', 'message' => 'Asistencia al 72% — acercándose al umbral de riesgo.'],
        ];

        foreach ($alertsData as $ad) {
            Alert::create($ad);
        }
    }
}
