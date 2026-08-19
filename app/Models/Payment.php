<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'gateway', 'amount', 'ref_num', 'card_number', 'status', 'paid_at', 'description',
    ];

    /* Relation Methods */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
    /* End Relation Methods */
}
