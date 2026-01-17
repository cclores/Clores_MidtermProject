<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class MenuItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'item_code',
        'name',
        'photo',
        'description',
        'price',
        'meal_type',
        'is_available',
        'prep_time_minutes',
        'calories',
        'spice_level',
        'serving_size',
        'allergens',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_available' => 'boolean',
        'prep_time_minutes' => 'integer',
        'calories' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the menu item's initials for avatar display
     */
    public function initials(): string
    {
        if (empty($this->name)) {
            return '?';
        }

        return Str::upper(
            Str::of($this->name)
                ->explode(' ')
                ->take(2)
                ->map(fn ($word) => Str::substr($word, 0, 1))
                ->implode('')
        );
    }
}
