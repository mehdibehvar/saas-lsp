<?php

namespace App\Core\Platform\Entities;

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Eloquent\Model;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;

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
}
