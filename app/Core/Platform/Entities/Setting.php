<?php

namespace App\Core\Platform\Entities;

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Eloquent\Model;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;

/**
 * @property int $id
 * @property SettingType $type
 * @property string $module
 * @property string $sub_module
 * @property string $title
 * @property string $key
 * @property string $value
 * @property string $description
 * @property object $payload
 * @property array $options
 * @property array $meta
 * @property boolean $hidden
 *
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $deleted_at
 */
class Setting extends Model
{
    use EntityHasMetadataTrait;

    protected $table = 'core_settings';

    protected $perPage = 20;

    protected $guarded = [];

    protected $casts = [
        'type' => SettingType::class,
        'payload' => 'object',
        'options' => 'array',
        'hidden' => 'boolean',
    ];

    public function metadata(): EntityMetadata
    {
        return new EntityMetadata('Setting', 'تنظیمات');
    }

    public static function allCached()
    {
        return Cache::remember('settings.all:' . App::getLocale(), 60 * 60 * 24 * 7, function () {
            return self::query()->pluck('value', 'key');
        });
    }

    public static function forgetCache()
    {
        Cache::forget('settings.all:' . App::getLocale());
    }

    public static function setMany($settings)
    {
        foreach ($settings as $key => $value) {
            self::set($key, $value);
        }
    }

    public static function set($key, $value)
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
