<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Pengaturan extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'pengaturan';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'key',
        'value',
        'grup',
    ];

    /**
     * Scope a query to filter by grup.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $grup
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByGrup($query, $grup)
    {
        return $query->where('grup', $grup);
    }

    /**
     * Get a setting value by key.
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public static function get($key, $default = null)
    {
        return Cache::remember("pengaturan.{$key}", 3600, function () use ($key, $default) {
            $setting = static::where('key', $key)->first();
            return $setting ? $setting->value : $default;
        });
    }

    /**
     * Set a setting value by key.
     *
     * @param string $key
     * @param mixed $value
     * @param string $grup
     * @return bool
     */
    public static function set($key, $value, $grup = 'umum')
    {
        $setting = static::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'grup' => $grup]
        );

        // Clear cache for this setting
        Cache::forget("pengaturan.{$key}");

        return $setting->wasRecentlyCreated || $setting->wasChanged();
    }
}
