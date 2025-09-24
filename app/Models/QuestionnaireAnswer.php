<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionnaireAnswer extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'health_check_id',
        'questionnaire_id',
        'selected_option_id',
        'points_earned'
    ];

    protected $casts = [
        'id' => 'string',
        'points_earned' => 'integer'
    ];

    public function healthCheck()
    {
        return $this->belongsTo(HealthCheck::class);
    }

    public function questionnaire()
    {
        return $this->belongsTo(Questionnaire::class);
    }

    public function selectedOption()
    {
        return $this->belongsTo(QuestionnaireOption::class, 'selected_option_id');
    }
}