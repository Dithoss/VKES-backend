<?php
namespace App\Observers;
use App\Models\Category;
use App\Models\HealthScreening;
use Illuminate\Support\Str;
class CategoryObserver{
    public function generateUniqueSlug(Category $Category):string{
        $slug = Str::slug($Category->name);
        
        $slug .= '-' . date('YmdHis');
        return $slug;
    }
   public function creating(Category $Category)
    {
        if (empty($Category->slug)) {
            $Category->slug = $this->generateUniqueSlug($Category);
        }
    }

    public function updating(Category $Category)
    {
        if ($Category->isDirty('name') || empty($Category->slug)) {
            $Category->slug = $this->generateUniqueSlug($Category);
        }
    }
}