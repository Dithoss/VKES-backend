<?php
namespace App\Resources\Health;
use App\Resources\Health\HealthCheckResource;
use App\Resources\Questionnaires\QuestionnaireResource;
use Illuminate\Http\Resources\Json\JsonResource;

class HealthScreeningResource extends JsonResource
{
    public function toArray($request)
    {
        $totalPeople = $this->whenLoaded('healthChecks')
            ? $this->healthChecks->pluck('patient_name')->unique()->count()
            : $this->healthChecks()->distinct('patient_name')->count('patient_name');
        
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'health_checks_count' => $this->whenCounted('healthChecks'),
            'questionnaires_count' => $this->whenCounted('questionnaires'),
            'total_people' => (int) $totalPeople,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s')
        ];
    }
}