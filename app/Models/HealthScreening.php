<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HealthScreening extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'slug',
        'image'
    ];
    
    protected $appends = [
        'jumlah_orang',
    ];
    
    protected $casts = [
        'id' => 'string',
    ];

    public function healthChecks()
    {
        return $this->hasMany(HealthCheck::class, 'screening_id');
    }

    public function questions()
    {
        return $this->hasMany(Questionnaire::class, 'screening_id');
    }

    public function questionnaires()
    {
        return $this->hasMany(Questionnaire::class, 'screening_id')->orderBy('order_number');
    }

    public function activeQuestionnaires()
    {
        return $this->hasMany(Questionnaire::class, 'screening_id')
                    ->where('is_active', true)
                    ->orderBy('order_number');
    }

    public function getJumlahOrangAttribute()
    {
        return $this->getUniquePatientsCount();
    }

    public function getActiveHealthChecksCount()
    {
        return $this->healthChecks()->where('status', 'completed')->count();
    }

    public function getUniquePatientsCount()
    {
        return $this->healthChecks()
                    ->distinct('patient_name')
                    ->count('patient_name');
    }
    
    public function getScreeningStats()
    {
        return [
            'jumlah_orang' => $this->getUniquePatientsCount(),
            'total_checks' => $this->healthChecks()->count(),
            'completed_checks' => $this->healthChecks()->where('status', 'completed')->count(),
            'pending_checks' => $this->healthChecks()->where('status', 'pending')->count(),
            'cancelled_checks' => $this->healthChecks()->where('status', 'cancelled')->count(),
            'total_questionnaires' => $this->questionnaires()->count(),
            'active_questionnaires' => $this->activeQuestionnaires()->count(),
        ];
    }

    public function getSummaryData()
    {
        return [
            'questionnaire_count' => $this->questionnaires()->count(),
            'participant_count' => $this->getUniquePatientsCount(),
            'completion_rate' => $this->getCompletionRate(),
        ];
    }

    public function getCompletionRate()
    {
        $totalChecks = $this->healthChecks()->count();
        $completedChecks = $this->healthChecks()->where('status', 'completed')->count();
        
        return $totalChecks > 0 ? round(($completedChecks / $totalChecks) * 100, 2) : 0;
    }
}