<?php

namespace App\Models;

use App\Traits\HasFormattedTimestamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Service extends Model
{
    use HasUuids, HasFactory, SoftDeletes, HasFormattedTimestamps;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'title',
        'description',
        'image',
        'published',
        'published_at',
        'slug',
    ];

    protected $casts = [
        'published' => 'boolean',
        'published_at' => 'datetime',
    ];

    
    public function informations()
    {
        return $this->hasMany(ServiceInformation::class);
    }

    public function informationsWithTrashed()
    {
        return $this->hasMany(ServiceInformation::class)->onlyTrashed();
    }

    public function resolvedInformations()
    {
        return $this->relationLoaded('informationsWithTrashed')
            ? $this->informationsWithTrashed
            : $this->informations;
    }

    protected static function booted()
    {
        // ketika melakukan delete (soft delete atau force delete)
        static::deleting(function (Service $service) {
            if ($service->isForceDeleting()) {
                // jika memaksa hapus, hapus permanen semua informations (termasuk yang softdeleted)
                $service->informations()->withTrashed()->get()->each->forceDelete();
            } else {
                // normal delete => soft delete informations
                $service->informations()->delete();
            }
        });

        // saat merestore service -> restore semua informations yang trashed
        static::restoring(function (Service $service) {
            $service->informations()->withTrashed()->get()->each->restore();
        });
    }
}
