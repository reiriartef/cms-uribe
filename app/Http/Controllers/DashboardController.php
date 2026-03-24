<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use App\Models\Student;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $students = Student::with('subjects')->get();

        $formatted = $students->map(function ($s) {
            return [
                'name'       => $s->name,
                'average'    => $s->average,
                'attendance' => $s->attendance,
                'predicted'  => $s->predicted_final,
                'riskLevel'  => $s->risk_level,
                'studyHours' => (float) $s->study_hours,
            ];
        });

        $total      = $formatted->count();
        $atRisk     = $formatted->where('riskLevel', 'danger')->count();
        $warning    = $formatted->where('riskLevel', 'warning')->count();
        $avgAtt     = $total > 0 ? round($formatted->avg('attendance')) : 0;
        $avgGrade   = $total > 0 ? round($formatted->avg('average'), 1) : 0;

        // Regression data (scatter plot)
        $regressionData = $formatted->map(fn ($s) => [
            'name'       => $s['name'],
            'attendance' => $s['attendance'],
            'average'    => $s['average'],
            'predicted'  => $s['predicted'],
            'studyHours' => $s['studyHours'],
        ])->values();

        // Regression line
        $regressionLine = $this->computeRegressionLine($regressionData);

        // Recent alerts
        $alerts = Alert::with('student')->latest('created_at')->take(10)->get()->map(fn ($a) => [
            'id'          => $a->id,
            'studentId'   => $a->student_id,
            'studentName' => $a->student->name,
            'type'        => $a->type,
            'message'     => $a->message,
            'date'        => $a->created_at->toDateString(),
        ]);

        return response()->json([
            'stats' => [
                'totalStudents'     => $total,
                'atRisk'            => $atRisk,
                'warning'           => $warning,
                'averageAttendance' => $avgAtt,
                'generalAverage'    => $avgGrade,
            ],
            'regressionData' => $regressionData,
            'regressionLine' => $regressionLine,
            'recentAlerts'   => $alerts,
        ]);
    }

    private function computeRegressionLine($data): array
    {
        $n = $data->count();
        if ($n < 2) return [];

        $sumX  = $data->sum('attendance');
        $sumY  = $data->sum('average');
        $sumXY = $data->sum(fn ($d) => $d['attendance'] * $d['average']);
        $sumX2 = $data->sum(fn ($d) => $d['attendance'] * $d['attendance']);

        $denom = $n * $sumX2 - $sumX * $sumX;
        if ($denom == 0) return [];

        $slope     = ($n * $sumXY - $sumX * $sumY) / $denom;
        $intercept = ($sumY - $slope * $sumX) / $n;

        $minX = $data->min('attendance');
        $maxX = $data->max('attendance');

        return [
            ['attendance' => $minX, 'trend' => round($slope * $minX + $intercept, 1)],
            ['attendance' => $maxX, 'trend' => round($slope * $maxX + $intercept, 1)],
        ];
    }
}
