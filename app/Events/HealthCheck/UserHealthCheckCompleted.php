<?php
namespace App\Events;

use App\Models\HealthCheck;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserHealthCheckCompleted
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public HealthCheck $healthCheck,
        public array $answers = []
    ) {
        //
    }
}