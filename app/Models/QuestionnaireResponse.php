<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class QuestionnaireResponse extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'questionnaire_id',
        'respondent_name',
        'age',
        'gender',
        'submitted_at',
        'result_summary',
        'score_a',
        'score_b',
        'score_c',
        'score_d'
    ];

    protected $casts = [
        'id' => 'string',
        'questionnaire_id' => 'string',
        'submitted_at' => 'datetime',
        'age' => 'integer',
        'score_a' => 'integer',
        'score_b' => 'integer',
        'score_c' => 'integer',
        'score_d' => 'integer'
    ];
    const GENDER_MALE = 'male';
    const GENDER_FEMALE = 'female';
    public static function getGenders()
    {
        return [
            self::GENDER_MALE => 'Laki-laki',
            self::GENDER_FEMALE => 'Perempuan'
        ];
    }

    public function questionnaire()
    {
        return $this->belongsTo(Questionnaire::class, 'questionnaire_id');
    }

    public function answers()
    {
        return $this->hasMany(QuestionnaireAnswer::class, 'response_id');
    }
    public function calculateScores()
    {
        $scores = ['A' => 0, 'B' => 0, 'C' => 0, 'D' => 0];
        
        foreach ($this->answers as $answer) {
            $choice = strtoupper($answer->selected_option);
            if (isset($scores[$choice])) {
                $scores[$choice]++;
            }
        }

        $this->update([
            'score_a' => $scores['A'],
            'score_b' => $scores['B'],
            'score_c' => $scores['C'],
            'score_d' => $scores['D']
        ]);

        return $scores;
    }

    public function getScoresArray()
    {
        return [
            'A' => $this->score_a ?? 0,
            'B' => $this->score_b ?? 0,
            'C' => $this->score_c ?? 0,
            'D' => $this->score_d ?? 0
        ];
    }

    public function getScorePercentages()
    {
        $total = ($this->score_a ?? 0) + ($this->score_b ?? 0) + ($this->score_c ?? 0) + ($this->score_d ?? 0);
        
        if ($total === 0) {
            return ['A' => 0, 'B' => 0, 'C' => 0, 'D' => 0];
        }

        return [
            'A' => round((($this->score_a ?? 0) / $total) * 100, 1),
            'B' => round((($this->score_b ?? 0) / $total) * 100, 1),
            'C' => round((($this->score_c ?? 0) / $total) * 100, 1),
            'D' => round((($this->score_d ?? 0) / $total) * 100, 1)
        ];
    }
}