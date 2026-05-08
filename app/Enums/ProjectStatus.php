<?php

namespace App\Enums;

enum ProjectStatus: string
{
    case ACTIVE = 'active';
    case FINISHED = 'finished';
    case ARCHIVED = 'archived';
}
