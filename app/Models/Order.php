<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'subtotal', 'discount', 'final_amount', 'status', 'description', 'tracking_code', 'cart_hash',
    ];

    /* Accessor Methods */
    protected function statusFa(): Attribute
    {
        return Attribute::get(fn () => match ($this->status) {
            'paid'     => ['text' => 'پرداخت‌شده', 'color' => 'success'],
            'failed'   => ['text' => 'خطا در انجام تراکنش', 'color' => 'danger'],
            'canceled' => ['text' => 'کنسل‌شده', 'color' => 'purple'],
            'pending'  => ['text' => 'معلق', 'color' => 'orange'],
            default    => ['text' => 'نامشخص', 'color' => 'secondary'],
        });
    }
    /* End Accessor Methods */

    /* Relation Methods */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
    /* End Relation Methods */
}
