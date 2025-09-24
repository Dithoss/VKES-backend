<?php

namespace App\Models;

use Illuminate\Support\Str;
use App\Enums\TrainingRegisterStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TrainingRegister extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    protected $table = 'training_register';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'user_id',
        'training_id',
        'name',
        'email',
        'institute',
        'phone',
        'position',
        'payment_date',
        'payment_type',
        'payment_method',
        'transaction_id',
        'is_present',
        'attendance_time',
    ];

    protected $casts = [
        'status' => TrainingRegisterStatus::class,
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function training()
    {
        return $this->belongsTo(Training::class)->withTrashed();
    }
}
