<?php

namespace App\Models;

use App\Traits\HasFormattedTimestamps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contact extends Model
{
    use HasUuids, SoftDeletes, HasFormattedTimestamps;

    protected $fillable = [
        'full_name',
        'email',
        'phone_number',
        'message'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function setPhoneNumberAttribute($value)
    {
        $value = preg_replace('/[^0-9+]/', '', $value);
        $this->attributes['phone_number'] = $value;
    }
}
