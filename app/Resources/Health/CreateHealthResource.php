<?php
namespace App\Resources\Health;

use App\Resources\Questionnaires\QuestionnaireAnswerResource;
use Illuminate\Http\Resources\Json\JsonResource;

class CreateHealthResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'screening_id' => $this->screening_id,
            'screening' => $this->screening->name,

            'patient_name' => $this->patient_name,   
            'check_date' => $this->check_date?->format('Y-m-d'),
            'result' => $this->result,
        ];
    }
}