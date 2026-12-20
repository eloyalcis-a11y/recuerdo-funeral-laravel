<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MemorialStateResource extends JsonResource
{
    public static $wrap = null;

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'full_name' => $this->full_name,
            'photos' => $this->visiblePhotos->map(fn ($p) => [
                'id' => $p->id,
                'url' => $p->url,
                'author_name' => $p->author_name,
                'relationship' => $p->relationship,
                'caption' => $p->caption,
            ])->values(),
            'condolences' => $this->visibleCondolences->map(fn ($c) => [
                'id' => $c->id,
                'author_name' => $c->author_name,
                'relationship' => $c->relationship,
                'message' => $c->message,
            ])->values(),
        ];
    }
}
