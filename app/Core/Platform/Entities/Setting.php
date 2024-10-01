<?php

declare(strict_types=1);

namespace App\Core\Platform\Entities;

use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\Platform\Enums\SettingType;
use App\Models\BaseModel;
use Illuminate\Support\Carbon;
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
 * @property array $tag
 * @property bool $hidden
 * @property array $tab
 * @property Carbon $created_at
 * @property Carbon $deleted_at
 */
class Setting extends BaseModel implements HasCoreMedia
{
    use InteractsWithCoreMedia;

    protected $table = 'core_settings';

    protected $perPage = 20;

    protected $guarded = [];

    protected $casts = [
        'type' => SettingType::class,
        'payload' => 'object',
        'options' => 'array',
        'tab' => 'array',
        'hidden' => 'boolean',
    ];

    public static function allCached()
    {
        return Cache::remember('settings.all:'.App::getLocale(), 60 * 60 * 24 * 7, function () {
            return self::query()->pluck('value', 'key');
        });
    }

    public static function forgetCache()
    {
        Cache::forget('settings.all:'.App::getLocale());
    }

    public static function setMany($settings)
    {
        foreach ($settings as $key => $value) {
            self::set($key, $value);
        }
    }

    public static function set($key, $value)
    {
        static::query()->updateOrCreate([
            'key' => $key,
        ], [
            'value' => $value,
        ]);
    }
    //
    //    public function getModuleName(): string
    //    {
    //        return 'platform';
    //    }
}
