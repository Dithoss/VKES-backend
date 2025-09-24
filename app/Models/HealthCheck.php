<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HealthCheck extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'screening_id',
        'patient_name',
        'gender',
        'age_range',
        'height',
        'weight',
        'blood_pressure',
        'check_date',
        'questionnaire_score',
        'result',
        'status',
        'notes'
    ];

    protected $casts = [
        'id' => 'string',
        'screening_id' => 'string',
        'check_date' => 'date',
        'height' => 'integer',
        'weight' => 'decimal:2',
        'questionnaire_score' => 'integer',
        'completed_at' => 'datetime'
    ];

    const STATUS_DRAFT = 'draft';
    const STATUS_IN_PROGRESS = 'in_progress';
    const STATUS_COMPLETED = 'completed';
    const STATUS_REVIEWED = 'reviewed';

    public function screening()
    {
        return $this->belongsTo(HealthScreening::class);
    }

    public function questionnaireAnswers()
    {
        return $this->hasMany(QuestionnaireAnswer::class);
    }

    public function calculateBmi(): ?float
    {
        if (!$this->height || !$this->weight) {
            return null;
        }
        
        $heightInMeters = $this->height / 100;
        return round($this->weight / ($heightInMeters * $heightInMeters), 2);
    }

    public function getBmiCategory(): ?string
    {
        $bmi = $this->calculateBmi();
        if (!$bmi) return null;

        if ($bmi < 18.5) return 'Underweight';
        if ($bmi < 25) return 'Normal';
        if ($bmi < 30) return 'Overweight';
        return 'Obese';
    }

    public function getFormattedAge(): string
    {
        $ageMap = [
            '<35' => 'Di bawah 35 tahun',
            '35-44' => '35-44 tahun',
            '45-54' => '45-54 tahun',
            '55-64' => '55-64 tahun',
            '65+' => '65 tahun ke atas'
        ];
        return $ageMap[$this->age_range] ?? $this->age_range;
    }

    public function getFormattedBloodPressure(): string
    {
        $bpMap = [
            '<80' => 'Di bawah 80 mmHg',
            '80-88' => '80-88 mmHg',
            '89-93' => '89-93 mmHg',
            '94-102' => '94-102 mmHg',
            '>102' => 'Di atas 102 mmHg'
        ];
        return $bpMap[$this->blood_pressure] ?? $this->blood_pressure;
    }

    public function getTotalScore(): int
    {
        return $this->questionnaireAnswers->sum('points_earned');
    }

    public function markAsCompleted(): void
    {
        $this->update([
            'status' => self::STATUS_COMPLETED,
            'completed_at' => now()
        ]);
    }

    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }
}