<?php

namespace App\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CertificateResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'training' => $this->training->name ?? null,
            'certificate_number' => $this->certificate_number,
            'qr_code' => $this->qr_code,
        ];
    }
}
