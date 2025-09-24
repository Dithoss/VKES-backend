<?php
namespace App\Observers;
use App\Models\HealthScreening;
use Illuminate\Support\Str;
class HealthScreeningObserver{
    public function generateUniqueSlug(HealthScreening $hs):string{
        $slug = Str::slug($hs->name);
        
        $slug .= '-' . date('YmdHis');
        return $slug;
    }
   public function creating(HealthScreening $hs)
    {
        if (empty($hs->slug)) {
            $hs->slug = $this->generateUniqueSlug($hs);
        }
    }

    public function updating(HealthScreening $hs)
    {
        if ($hs->isDirty('name') || empty($hs->slug)) {
            $hs->slug = $this->generateUniqueSlug($hs);
        }
    }
}