<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Training extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    protected $table = 'trainings';     
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'name',
        'slug',
        'start_date',
        'end_date',
        'description',
        'certificate_template',
        'photo',
        'price_dosen',
        'price_mahasiswa',
        'price_umum',
        'execution_start_time',
        'execution_end_time',
    ];

    public function trainingRegisters()
    {
        return $this->hasMany(TrainingRegister::class);
    }
}