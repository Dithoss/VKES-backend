<?php
namespace App\Listeners;

use App\Events\UserHealthCheckCompleted;
use App\Jobs\CalculateHealthScore;
use App\Jobs\SendHealthCheckNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class ProcessHealthCheckResults implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(UserHealthCheckCompleted $event): void
    {
        try {
            CalculateHealthScore::dispatch($event->healthCheck, $event->answers);
            
        } catch (\Exception $e) {
            Log::error('Failed to process health check results', [
                'health_check_id' => $event->healthCheck->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}