<?php

namespace App\Models;

use App\Traits\HasFormattedTimestamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProfileWebsite extends Model
{
    use HasFactory,HasUuids,SoftDeletes,HasFormattedTimestamps;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'image',
        'about',
        'visi',
        'misi'
    ];
}
