<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Video extends Model
{
    use SoftDeletes;

    /** Matches watch?v=, youtu.be/, embed/, shorts/ and live/ URLs. */
    public const YOUTUBE_PATTERN = '~(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/|v/)|youtu\.be/)([A-Za-z0-9_-]{11})~';

    protected $fillable = [
        'title',
        'description',
        'youtube_url',
        'thumbnail',
        'duration',
        'recorded_at',
        'status',
        'sort_order',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'recorded_at' => 'date',
        'sort_order' => 'integer',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')
            ->orderByDesc('recorded_at')
            ->orderByDesc('created_at');
    }

    public static function extractYoutubeId(?string $url): ?string
    {
        if ($url && preg_match(self::YOUTUBE_PATTERN, $url, $m)) {
            return $m[1];
        }

        return null;
    }

    public function youtubeId(): ?string
    {
        return self::extractYoutubeId($this->youtube_url);
    }

    public function thumbnailUrl(): ?string
    {
        if ($this->thumbnail) {
            return Storage::disk('public')->url($this->thumbnail);
        }

        $id = $this->youtubeId();

        return $id ? "https://i.ytimg.com/vi/{$id}/hqdefault.jpg" : null;
    }
}
