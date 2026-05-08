<?php

namespace App\Enums;

enum WorkLogStatus : string
{
    //

    case PENDING = 'pending';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
}
