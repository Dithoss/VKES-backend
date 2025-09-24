<?php

namespace App\Observers;

use App\Models\Training;
use Illuminate\Support\Str;

class TrainingObserver
{
    public function creating(Training $training)
    {
        if (empty($training->slug)) {
            $training->slug = Str::slug($training->name);
        }
    }

    public function updating(Training $training)
    {
        if ($training->isDirty('name')) {
            $training->slug = Str::slug($training->name);
        }
    }
}
