<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Chapter extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id', 'title', 'description', 'order', 'is_published',
    ];

    /* Scope Methods */
    public function scopePublished($query)
    {
        return $query->where('is_published', 1);
    }
    /* End Scope Methods */

    /* Accessor Methods */
    public function lessonsCount(): Attribute
    {
        return Attribute::make(get: fn() => $this->lessons()->count());
    }
    /* End Accessor Methods */

    /* Relation Methods */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('order');
    }
    /* End Relation Methods */
}
