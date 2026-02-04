<?php

namespace App\Enums;

enum TaskStatus: string
{
    case New = 'NEW';
    case Backlog = 'BACKLOG';
    case Pending = 'PENDING';
    case InProgress = 'IN_PROGRESS';
    case Completed = 'COMPLETED';
    case Cancelled = 'CANCELLED';
}
