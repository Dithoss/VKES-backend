<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionnaireResponseAnswer extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'questionnaire_response_answers';

    protected $fillable = [
        'response_id',
        'question_id',
        'selected_option'
    ];

    protected $casts = [
        'id' => 'string',
        'response_id' => 'string',
        'question_id' => 'string'
    ];

    public function response()
    {
        return $this->belongsTo(QuestionnaireResponse::class, 'response_id');
    }

    public function question()
    {
        return $this->belongsTo(Questionnaire::class, 'question_id');
    }

    public function getDisplayAnswerAttribute()
    {
        return 'Option ' . $this->selected_option;
    }

    public function scopeWithOption($query, $option)
    {
        return $query->where('selected_option', strtoupper($option));
    }
}