<?php
namespace App\Events\HealthCheck;

use App\Models\HealthScreening;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class HealthScreeningUpdated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public HealthScreening $healthScreening)
    {
        //
    }
}