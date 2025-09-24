<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory, HasUuids, SoftDeletes;
    
    protected $fillable = [
        'name',
        'slug',
    ];

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    public function news(): HasMany
    {
        return $this->hasMany(News::class);
    }
     public function hasRelations(): bool
    {
        return $this->articles()->exists() || 
               $this->news()->exists();
    }
    public function getActiveRelations(): array
    {
        $relations = [];

        if ($this->articles()->exists()) {
            $relations[] = 'artikel';
        }

        if ($this->news()->exists()) {
            $relations[] = 'berita';
        }

        return $relations;
    }
    public function getRelationCounts(): array
    {
        return [
            'articles' => $this->articles()->count(),
            'news' => $this->news()->count(),
        ];
    }
}
