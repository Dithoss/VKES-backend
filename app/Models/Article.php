<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory, HasUuids, SoftDeletes;
    protected $fillable = [
        'category_id', 'image', 'title', 'description', 'published', 'user_id', 'slug','published_at'
    ];
    public function category(){
        return $this->belongsTo(Category::class);
    }
    public function author()
{
    return $this->belongsTo(User::class, 'user_id');
}
}
