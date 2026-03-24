<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'cedula',
        'name',
        'email',
        'year',
        'section',
        'study_hours',
    ];

    protected function casts(): array
    {
        return [
            'study_hours' => 'decimal:1',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class, 'student_subject')
            ->withPivot('grade1', 'grade2', 'grade3', 'attendance')
            ->withTimestamps();
    }

    public function alerts(): HasMany
    {
        return $this->hasMany(Alert::class);
    }

    // ---- Computed attributes ----

    public function getAverageAttribute(): float
    {
        $grades = $this->subjects->flatMap(function ($subject) {
            return collect([$subject->pivot->grade1, $subject->pivot->grade2, $subject->pivot->grade3])
                ->filter(fn ($g) => $g !== null);
        });

        return $grades->count() > 0
            ? round($grades->avg(), 1)
            : 0;
    }

    public function getAttendanceAttribute(): int
    {
        $subs = $this->subjects;

        return $subs->count() > 0
            ? (int) round($subs->avg('pivot.attendance'))
            : 0;
    }

    public function getPredictedFinalAttribute(): float
    {
        $avg = $this->average;
        $att = $this->attendance;

        return round($avg * 0.85 + ($att / 100) * 3, 1);
    }

    public function getRiskLevelAttribute(): string
    {
        $predicted = $this->predicted_final;

        if ($predicted < 10) return 'danger';
        if ($predicted < 13) return 'warning';
        return 'normal';
    }
}
