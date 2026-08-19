<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lesson extends Model
{
    use HasFactory;
    protected $fillable = [
        'chapter_id', 'title', 'order', 'video', 'duration', 'attachment', 'is_free',
    ];

    /* Accessor Methods */
    public function getFormattedDurationAttribute(): string
    {
        $minutes = $this->duration;

        if ($minutes < 60) {
            return str_pad($minutes, 2, '0', STR_PAD_LEFT) . ' دقیقه';
        }

        $hours = intdiv($minutes, 60);
        $remainingMinutes = $minutes % 60;

        return $hours . ':' . str_pad($remainingMinutes, 2, '0', STR_PAD_LEFT) . ' ساعت';
    }
    /* End Accessor Methods */

    /* Relation Methods */
    public function chapter(): BelongsTo
    {
        return $this->belongsTo(Chapter::class);
    }
    /* End Relation Methods */
}
