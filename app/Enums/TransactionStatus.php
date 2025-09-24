<?php

namespace App\Enums;

enum TransactionStatus:string
{
    case UNPAID = 'UNPAID';
    case REFUND = 'REFUND';
    case PAID = 'PAID';
    case FAILED = 'FAILED';
    case EXPIRED = 'EXPIRED';
}
