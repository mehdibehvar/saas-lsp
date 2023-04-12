<?php

namespace App\Core\Platform\Entities;

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Eloquent\Model;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;

class Setting extends Model
{
    use EntityHasMetadataTrait;

    protected $table = 'core_settings';

    protected $perPage = 20;

    protected $guarded = [];

    protected $casts = [
        'type' => SettingType::class,
        'payload' => 'array',
        'options' => 'array',
    ];

    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata {
        return new EntityMetadata('Setting', 'تنظیمات');
	}

    public function getSettingPayloadAttribute(): object|null
    {
        return json_decode($this->attributes['payload']);
    }

    public function getSettingOptionsAttribute(): object|null
    {
        return json_decode($this->attributes['options']);
    }
}
