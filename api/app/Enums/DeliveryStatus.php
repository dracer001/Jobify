<?php // DeliveryStatus.php
namespace App\Enums;

enum DeliveryStatus: string
{
    case Submitted = 'submitted';
    case Accepted = 'accepted';
    case ChangesRequested = 'changes_requested';
}