<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Gallery */
class GalleryResource extends JsonResource
{
    /** Set to true on the detail endpoint to include the full image list. */
    public bool $withImages = false;

    public function withImages(): static
    {
        $this->withImages = true;

        return $this;
    }

    public function toArray(Request $request): array
    {
        $images = $this->imageUrls();

        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'cover_url' => $this->coverUrl(),
            'image_count' => count($images),
            'event_date' => $this->event_date?->toDateString(),
            'images' => $this->when($this->withImages, $images),
            'updated_at' => $this->updated_at,
        ];
    }
}
