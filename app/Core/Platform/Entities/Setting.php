<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\Platform\Entities;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaDefaultsEnum;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\Platform\Enums\SettingType;
use App\Models\BaseModel;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;

/**
 * @property int         $id
 * @property SettingType $type
 * @property string      $module
 * @property string      $sub_module
 * @property string      $title
 * @property string      $key
 * @property string      $value
 * @property string      $description
 * @property object      $payload
 * @property array       $options
 * @property array       $tag
 * @property bool        $hidden
 * @property array       $tab
 * @property Carbon      $created_at
 * @property Carbon      $deleted_at
 */
class Setting extends BaseModel implements HasCoreMedia
{
    use InteractsWithCoreMedia;

    protected $table = 'core_settings';

    protected $perPage = 20;

    protected $guarded = [];

    protected $casts = [
        'type'    => SettingType::class,
        'payload' => 'object',
        'options' => 'array',
        'tab'     => 'array',
        'hidden'  => 'boolean',
    ];

    public static function allCached()
    {
        return Cache::remember('settings.all:' . App::getLocale(), 60 * 60 * 24 * 7, static function () {
            return self::query()->pluck('value', 'key');
        });
    }

    public static function forgetCache(): void
    {
        Cache::forget('settings.all:' . App::getLocale());
    }

    public static function setMany($settings): void
    {
        foreach ($settings as $key => $value) {
            self::set($key, $value);
        }
    }

    public static function set($key, $value): void
    {
        static::query()->updateOrCreate([
            'key' => $key,
        ], [
            'value' => $value,
        ]);
    }

    public function getMediaDefaultReplacements(): array
    {
        return [
            MediaCollectionEnum::IMAGE->value => MediaDefaultsEnum::LOGO->value,
        ];
    }

    //
    //    public function getModuleName(): string
    //    {
    //        return 'platform';
    //    }
}
