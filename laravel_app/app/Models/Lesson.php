<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Lesson extends Model
{
    use HasFactory;

    protected $fillable = [
        'section_id',
        'title',
        'video_url',
        'video_source',
        'video_path',
        'thumbnail_path',
        'mime_type',
        'content',
        'sort_order',
        'views_count',
    ];

    protected $appends = [
        'thumbnail_url',
        'is_native_video',
    ];

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    public function progresses(): HasMany
    {
        return $this->hasMany(LessonProgress::class);
    }

    public function getVideoUrlAttribute($value): string
    {
        if (($this->attributes['video_source'] ?? 'external') === 'upload' && !empty($this->attributes['video_path'])) {
            return route('media.show', ['path' => $this->attributes['video_path']]);
        }

        return (string) ($value ?? '');
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        if (empty($this->attributes['thumbnail_path'])) {
            return null;
        }

        return route('media.show', ['path' => $this->attributes['thumbnail_path']]);
    }

    public function getIsNativeVideoAttribute(): bool
    {
        if (($this->attributes['video_source'] ?? 'external') === 'upload') {
            return true;
        }

        $url = strtolower((string) ($this->attributes['video_url'] ?? ''));

        return Str::endsWith($url, ['.mp4', '.m3u8', '.mpd', '.webm']);
    }
}
