<?php

namespace App\Observers;

use App\Models\Service;
use Illuminate\Support\Str;

class ServiceObserver
{

    public function genereteUniqueSlug(Service $service)
    {
        $slug = Str::slug($service->title);
        $originalSlug = $slug;

        if (Service::where('slug', $slug)->where('id', '!=', $service->id)->exists()){
            $slug = $originalSlug . '-' . date('YmdHis');
        }

        return $slug;
    }
    public function saving(Service $service)
    {
        if ($service->isDirty('title')) {
            $service->slug = $this->genereteUniqueSlug($service);
        }
    }
}
