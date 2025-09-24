<?php

namespace App\Enums;

enum TrainingRegisterStatus: string
{
    case PENDING = 'pending';
    case PAID = 'lunas';
    case CANCELLED = 'dibatalkan';
}
