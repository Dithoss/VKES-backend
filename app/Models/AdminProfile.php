<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class AdminProfile extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    protected $table = 'admin_profiles';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'user_id',
        'title',
        'image',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
