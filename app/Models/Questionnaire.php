<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Questionnaire extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'screening_id',
        'question',
        'order_number',
        'is_active'
    ];

    protected $casts = [
        'id' => 'string',
        'is_active' => 'boolean'
    ];

    public function healthScreening()
    {
        return $this->belongsTo(HealthScreening::class, 'screening_id');
    }

    public function options()
    {
        return $this->hasMany(QuestionnaireOption::class)->orderBy('order_number');
    }

    public function answers()
    {
        return $this->hasMany(QuestionnaireAnswer::class);
    }
}