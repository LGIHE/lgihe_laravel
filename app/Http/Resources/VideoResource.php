<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Video */
class VideoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $youtubeId = $this->youtubeId();

        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'youtube_url' => $this->youtube_url,
            'youtube_id' => $youtubeId,
            'embed_url' => $youtubeId ? "https://www.youtube-nocookie.com/embed/{$youtubeId}" : null,
            'thumbnail_url' => $this->thumbnailUrl(),
            'duration' => $this->duration,
            'recorded_at' => $this->recorded_at?->toDateString(),
        ];
    }
}
