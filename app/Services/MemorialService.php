<?php

namespace App\Services;

use App\Models\Memorial;
use App\Models\MemorialCondolence;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class MemorialService
{
    /**
     * Resolve a memorial by slug or fall back to the default memorial.
     */
    public function resolve(?string $slug = null): Memorial
    {
        if ($slug) {
            return Memorial::where('slug', $slug)->firstOrFail();
        }

        return Memorial::where('is_default', true)->first()
            ?? Memorial::firstOrFail();
    }

    /**
     * Create a new memorial with a unique slug and set it as default.
     */
    public function create(string $fullName): Memorial
    {
        $baseSlug = Str::slug($fullName) ?: 'homenaje';
        $slug = $baseSlug;
        $counter = 2;

        while (Memorial::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        Memorial::query()->update(['is_default' => false]);

        return Memorial::create([
            'slug' => $slug,
            'full_name' => $fullName,
            'short_name' => Str::of($fullName)->explode(' ')->take(2)->implode(' '),
            'brand_name' => 'Recuerdo Eterno',
            'funeral_home_name' => 'Memorial San Ángel',
            'disposition_type' => 'Cremación',
            'visits' => 1,
            'is_default' => true,
        ]);
    }

    /**
     * Update memorial details and default status.
     */
    public function update(Memorial $memorial, array $data, bool $isDefault): Memorial
    {
        if ($isDefault) {
            Memorial::where('id', '!=', $memorial->id)->update(['is_default' => false]);
        }

        $data['is_default'] = $isDefault;
        $memorial->update($data);

        return $memorial;
    }

    /**
     * Store uploaded photos on the public disk and attach them to the memorial.
     *
     * @param  array<int, UploadedFile>  $files
     */
    public function addPhotos(Memorial $memorial, array $files, string $authorName, ?string $relationship, ?string $caption): void
    {
        foreach ($files as $file) {
            $path = $file->store('memorials', 'public');

            $memorial->photos()->create([
                'url' => '/storage/' . $path,
                'author_name' => $authorName,
                'relationship' => $relationship,
                'caption' => $caption,
                'is_visible' => true,
            ]);
        }
    }

    /**
     * Attach a new condolence message to the memorial.
     */
    public function addCondolence(Memorial $memorial, string $authorName, ?string $relationship, string $message): MemorialCondolence
    {
        return $memorial->condolences()->create([
            'author_name' => $authorName,
            'relationship' => $relationship,
            'message' => $message,
            'is_visible' => true,
        ]);
    }
}
