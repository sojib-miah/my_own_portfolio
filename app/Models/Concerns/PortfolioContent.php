<?php

namespace App\Models\Concerns;

use App\Support\Portfolio;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

/** Shared by every model shown on the public site: any change drops the cached copy. */
trait PortfolioContent
{
    protected static function bootPortfolioContent(): void
    {
        static::saved(fn () => Portfolio::flush());
        static::deleted(fn () => Portfolio::flush());
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /** The given fields, in Bangla where the visitor reads Bangla and a translation was written. */
    public function localized(string ...$fields): array
    {
        $bangla = app()->getLocale() === 'bn' ? array_filter($this->bn ?? []) : [];

        return [...$this->only($fields), ...array_intersect_key($bangla, array_flip($fields))];
    }

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'item';
        $slug = $base;

        for ($i = 2; static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists(); $i++) {
            $slug = "{$base}-{$i}";
        }

        return $slug;
    }
}
