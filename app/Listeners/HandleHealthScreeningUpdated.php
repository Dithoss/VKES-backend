<?php
namespace App\Listeners;

use App\Events\HealthCheck\HealthScreeningUpdated;
use App\Models\HealthScreening;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class HandleHealthScreeningUpdated implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(HealthScreeningUpdated $event): void
    {
        try {
            $this->clearRelatedCaches($event->healthScreening);
            
            Log::info('Health screening updated', [
                'screening_id' => $event->healthScreening->id,
                'name' => $event->healthScreening->name,
            ]);
            
        } catch (\Exception $e) {
            Log::error('Failed to handle health screening updated event', [
                'screening_id' => $event->healthScreening->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    private function clearRelatedCaches(HealthScreening $screening): void
    {
        Cache::forget("screening_stats_{$screening->id}");
        Cache::forget('active_screenings');
        Cache::tags(['health_screenings'])->flush();
    }
}