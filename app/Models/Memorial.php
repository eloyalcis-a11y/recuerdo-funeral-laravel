<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Memorial extends Model
{
    protected $fillable = [
        'slug',
        'brand_name',
        'funeral_home_name',
        'full_name',
        'short_name',
        'birth_year',
        'birth_place',
        'birth_date',
        'death_year',
        'death_place',
        'death_date',
        'age_text',
        'service_title',
        'service_city',
        'service_date',
        'service_time',
        'disposition_type',
        'disposition_place',
        'disposition_date',
        'short_url_label',
        'visits',
        'is_default',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'visits' => 'integer',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function photos(): HasMany
    {
        return $this->hasMany(MemorialPhoto::class)->latest();
    }

    public function visiblePhotos(): HasMany
    {
        return $this->hasMany(MemorialPhoto::class)->where('is_visible', true)->latest();
    }

    public function condolences(): HasMany
    {
        return $this->hasMany(MemorialCondolence::class)->latest();
    }

    public function visibleCondolences(): HasMany
    {
        return $this->hasMany(MemorialCondolence::class)->where('is_visible', true)->latest();
    }

    public function participantsCount(): int
    {
        $photoAuthors = $this->photos->pluck('author_name');
        $condAuthors = $this->condolences->pluck('author_name');

        $unique = $photoAuthors
            ->merge($condAuthors)
            ->filter()
            ->map(fn ($name) => mb_strtolower(trim($name)))
            ->unique();

        return max($unique->count(), 1);
    }
}
