<?php

namespace App\Models;

use App\Traits\HasFormattedTimestamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ServiceInformation extends Model
{
    use HasFactory, HasUuids, SoftDeletes,HasFormattedTimestamps;

    protected $table = 'service_information';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'service_id',
        'question',
        'answer',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
