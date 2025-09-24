<?php
namespace App\Jobs;

use App\Models\HealthCheck;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CalculateHealthScore implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public HealthCheck $healthCheck,
        public array $answers = []
    ) {
        //
    }

    public function handle(): void
    {
        try {
            DB::beginTransaction();
            
            $totalScore = collect($this->answers)->sum('points');
            $maxPossibleScore = $this->calculateMaxPossibleScore();
            
            $scorePercentage = $maxPossibleScore > 0 
                ? round(($totalScore / $maxPossibleScore) * 100, 2) 
                : 0;
            
            $this->healthCheck->update([
                'total_score' => $totalScore,
                'score_percentage' => $scorePercentage,
                'max_possible_score' => $maxPossibleScore,
                'processed_at' => now(),
                'status' => 'completed',
            ]);
            
            DB::commit();
            
            Log::info('Health score calculated', [
                'health_check_id' => $this->healthCheck->id,
                'total_score' => $totalScore,
                'percentage' => $scorePercentage,
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Failed to calculate health score', [
                'health_check_id' => $this->healthCheck->id,
                'error' => $e->getMessage(),
            ]);
            
            throw $e;
        }
    }

    private function calculateMaxPossibleScore(): int
    {
        return \App\Models\Questionnaire::where('screening_id', $this->healthCheck->screening_id)
            ->withMax('options', 'points')
            ->get()
            ->sum('options_max_points');
    }
}