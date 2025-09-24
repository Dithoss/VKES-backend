<?php

namespace App\Resources\Health;

use App\Resources\Questionnaires\QuestionnaireAnswerResource;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class QuestionnaireAnswerWithRiskResource extends ResourceCollection
{
    protected $riskData;

    public function __construct($resource, $riskData = null)
    {
        parent::__construct($resource instanceof Collection 
            ? $resource 
            : collect($resource)
        );

        $this->riskData = $riskData;
    }

    public function toArray(Request $request): array
    {
        return [
            'answers' => QuestionnaireAnswerResource::collection($this->collection),
            'summary' => $this->riskData
        ];
    }
}