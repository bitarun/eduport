<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Faq extends Model
{
    protected $fillable = [
        'question', 'answer', 'order', 'course_id',
    ];

    /* Relation Methods */
    public function courses(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
    /* End Relation Methods */
}
