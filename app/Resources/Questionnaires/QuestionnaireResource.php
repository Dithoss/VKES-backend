<?php
namespace App\Resources\Questionnaires;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuestionnaireResource extends JsonResource
{
    public function toArray(Request $request): array
    {
       $optionsText = '';
        
        if ($this->relationLoaded('options')) {
            $optionsText = $this->options->pluck('option_text')->implode(', ');
        } elseif ($this->resource && $this->resource->options()->exists()) {
            $optionsText = $this->resource->options()->pluck('option_text')->implode(', ');
        }

        return [
            'id' => $this->id,
            'question' => $this->question,
            'order_number' => $this->order_number,
            'options_text' => $optionsText, 
            'options' => QuestionnaireOptionResource::collection($this->whenLoaded('options')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s')
        ];
    }
}
