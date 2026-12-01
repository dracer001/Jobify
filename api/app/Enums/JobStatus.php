<?php // JobStatus.php
namespace App\Enums;

enum JobStatus: string
{
    case Open = 'open';
    case InProgress = 'in_progress';
    case Delivered = 'delivered';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
}