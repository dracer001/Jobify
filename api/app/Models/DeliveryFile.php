<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryFile extends Model
{
    use HasFactory;

    protected $fillable = ['path', 'original_name', 'size_bytes'];

    public function delivery(): BelongsTo
    {
        return $this->belongsTo(Delivery::class);
    }
}