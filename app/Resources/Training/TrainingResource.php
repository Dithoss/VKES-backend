<?php

namespace App\Resources\Training;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrainingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'slug'        => $this->slug,
            'name'        => $this->name,
            'description' => $this->description,
            'start_date'  => $this->start_date,
            'end_date'    => $this->end_date,
            'certificate_template' => $this->certificate_template,
            'photo' => $this->photo,
            'price_dosen' => $this->price_dosen,
            'price_mahasiswa' => $this->price_mahasiswa,
            'price_umum' => $this->price_umum,
            'execution_start_time' => $this->execution_start_time,
            'execution_end_time' => $this->execution_end_time,
            'days_until_start' => $this->daysUntilStart(),
            'created_at'  => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at'  => $this->updated_at?->format('Y-m-d H:i:s'),
            'deleted_at'  => $this->deleted_at?->format('Y-m-d H:i:s'),
        ];
    }

    private function daysUntilStart(): int
    {
        return now()->diffInDays($this->start_date);
    }
}
