<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Category $category) {
            if ($category->isDirty('title') || empty($category->slug)) {
                $baseSlug = Str::slug($category->title);
                $slug = $baseSlug;
                $counter = 1;

                while (
                    static::where('slug', $slug)
                        ->where('id', '!=', $category->id ?? 0)
                        ->exists()
                ) {
                    $slug = $baseSlug . '-' . $counter++;
                }

                $category->slug = $slug;
            }
        });
    }

    public function games(): HasMany
    {
        return $this->hasMany(Game::class);
    }
}