<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'brief', 'teacher_id', 'category_id', 'status', 'level', 'thumbnail', 'is_special', 'duration',
        'total_videos', 'price', 'discount', 'has_discount', 'description', 'video_link', 'demo',
    ];

    protected function casts(): array
    {
        return [
            'is_special' => 'boolean',
            'has_discount' => 'boolean',
            'status' => 'boolean',
        ];
    }

    /* Accessor Methods */
    protected function levelFa(): Attribute
    {
        return Attribute::make(get: fn() => match ($this->level) {
            'beginner' => ['text' => 'مقدماتی', 'color' => 'primary'],
            'intermediate' => ['text' => 'متوسط', 'color' => 'purple'],
            'advanced' => ['text' => 'پیشرفته', 'color' => 'orange'],
            default => ['text' => 'نامشخص', 'color' => 'info'],
        });
    }

    protected function isEnrolled(): Attribute
    {
        return Attribute::get(function ($value) {
            return $this->enrollments()
                ->where('user_id', auth()->id())
                ->where('is_active', true)
                ->exists();
        });
    }

    protected function discountAmount(): Attribute
    {
        return Attribute::get(
            fn() => $this->discount !== 0 && $this->has_discount
            ? ($this->discount * $this->price) / 100
            : 0
        );
    }

    protected function finalPrice(): Attribute
    {
        return Attribute::get(
            fn() => $this->price - $this->discount_amount
        );
    }

    protected function hasDiscountAmount(): Attribute
    {
        return Attribute::get(
            fn() => $this->discount !== 0 && $this->has_discount
        );
    }

    protected function durationFormat(): Attribute
    {
        return Attribute::get(function () {
            return $this->duration >= 60 ? round($this->duration / 60) . ' ساعت' : $this->duration . ' دقیقه';
        });
    }

    /* End Accessor Methods */

    /* Relation Methods */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function chapters(): HasMany
    {
        return $this->hasMany(Chapter::class)->orderBy('order');
    }

    // this method allows you to use $course->lessons instead $course→chapter->lesson.
    public function lessons()
    {
        return $this->hasManyThrough(Lesson::class, Chapter::class);
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class)->orderBy('order');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function carts(): BelongsToMany
    {
        return $this->belongsToMany(Cart::class, 'cart_items')->withPivot('price')->withTimestamps();
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
    /* End Relation Methods */
}
