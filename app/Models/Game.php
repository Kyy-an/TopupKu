<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Game extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'publisher',
        'slug',
        'cover',
        'banner',
        'input_fields',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'input_fields' => 'array',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Game $game) {
            if ($game->isDirty('title') || empty($game->slug)) {
                $baseSlug = Str::slug($game->title);
                $slug = $baseSlug;
                $counter = 1;

                while (
                    static::where('slug', $slug)
                        ->where('id', '!=', $game->id ?? 0)
                        ->exists()
                ) {
                    $slug = $baseSlug . '-' . $counter++;
                }

                $game->slug = $slug;
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}