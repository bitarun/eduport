<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Teacher extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'first_name', 'last_name', 'email', 'mobile', 'avatar', 'degree', 'description',
    ];

    /* Accessor Methods */
    protected function name(): Attribute
    {
        return Attribute::make(get: fn () => "{$this->first_name} {$this->last_name}");
    }
    /* End Accessor Methods */

    /* Relation Methods */
    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }
    /* End Relation Methods */
}
