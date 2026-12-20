<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/** Single-row model that owns the site's media (logo, favicon, shared media library). */
class SiteAsset extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $guarded = [];

    public static function instance(): self
    {
        return static::query()->firstOrCreate(['id' => 1]);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('logo')->singleFile();
        $this->addMediaCollection('favicon')->singleFile();
        $this->addMediaCollection('library');
    }

    /** Base query for shared Media Library items (images and videos). */
    public static function libraryQuery(): Builder
    {
        return Media::query()
            ->where('model_type', static::class)
            ->where('model_id', static::instance()->id)
            ->where('collection_name', 'library');
    }

    /** Filter a Media Library query by media type ('image' or 'video'). */
    public static function filterLibraryByType(Builder $query, string $type): Builder
    {
        $videoExts = ['%.mp4', '%.webm', '%.mov', '%.ogg', '%.m4v'];

        return match ($type) {
            'video' => $query->where(function (Builder $q) use ($videoExts) {
                $q->where('mime_type', 'like', 'video/%');
                foreach ($videoExts as $ext) {
                    $q->orWhere('file_name', 'like', $ext);
                }
            }),
            'image' => $query->where('mime_type', 'like', 'image/%'),
            default => $query,
        };
    }

    /** Determine whether a Media item is a video. */
    public static function isVideo(Media $media): bool
    {
        return str_starts_with((string) $media->mime_type, 'video/')
            || in_array(strtolower(pathinfo((string) $media->file_name, PATHINFO_EXTENSION)), ['mp4', 'webm', 'mov', 'ogg', 'm4v'], true);
    }

    /** Find a single Media Library item by ID. */
    public static function findLibraryMedia(?int $id): ?Media
    {
        return $id ? static::libraryQuery()->find($id) : null;
    }

    /** Store a file in the shared Media Library. */
    public static function addToLibrary(string $path, string $originalName, ?string $name = null, bool $preservingOriginal = true): Media
    {
        $adder = static::instance()->addMedia($path);

        if ($preservingOriginal) {
            $adder->preservingOriginal();
        }

        return $adder
            ->usingFileName($originalName)
            ->usingName($name ?: pathinfo($originalName, PATHINFO_FILENAME))
            ->toMediaCollection('library');
    }

    /** URL of a media collection, or null when nothing is uploaded. */
    public static function url(string $collection): ?string
    {
        static $cache = [];

        if (! array_key_exists($collection, $cache)) {
            try {
                $cache[$collection] = static::instance()->getFirstMediaUrl($collection) ?: null;
            } catch (\Throwable) {
                $cache[$collection] = null;
            }
        }

        return $cache[$collection];
    }
}
