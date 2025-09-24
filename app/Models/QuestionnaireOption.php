<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class QuestionnaireOption extends Model
{
   use HasFactory, HasUuids;

    protected $fillable = [
        'questionnaire_id',
        'option_text',
        'points',
        'order_number'
    ];

    protected $casts = [
        'id' => 'string',
        'points' => 'integer'
    ];

    public function questionnaire()
    {
        return $this->belongsTo(Questionnaire::class);
    }

    public function answers()
    {
        return $this->hasMany(QuestionnaireAnswer::class, 'selected_option_id');
    }
}