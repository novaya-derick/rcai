<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['key', 'value'];

    private static ?array $cache = null;

    /** Get a setting; falls back to the default in config/cms.php. */
    public static function get(string $key, ?string $default = null): ?string
    {
        self::$cache ??= static::pluck('value', 'key')->all();

        if (array_key_exists($key, self::$cache) && self::$cache[$key] !== null) {
            return self::$cache[$key];
        }

        foreach (config('cms.settings') as $group) {
            if (isset($group[$key])) {
                return $group[$key][2];
            }
        }

        return $default;
    }

    /**
     * Parse a "tags" setting into [['label' => ..., 'url' => ...], ...].
     * Supports JSON (new format) and legacy comma-separated labels.
     */
    public static function tags(string $key): array
    {
        $raw = (string) static::get($key);
        $decoded = json_decode($raw, true);

        if (is_array($decoded)) {
            $items = $decoded;
        } else {
            $items = array_map(fn ($label) => ['label' => $label, 'url' => ''], explode(',', $raw));
        }

        return collect($items)
            ->map(fn ($i) => ['label' => trim((string) ($i['label'] ?? '')), 'url' => trim((string) ($i['url'] ?? ''))])
            ->filter(fn ($i) => $i['label'] !== '')
            ->values()
            ->all();
    }

    public static function put(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        self::$cache = null;
    }
}
