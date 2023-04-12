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
        'payload' => 'object',
        'options' => 'array',
    ];

    public function metadata(): EntityMetadata
    {
        return new EntityMetadata('Setting', 'تنظیمات');
    }

    public function separatedValues()
    {
        if (! $this->value) {
            return null;
        }
        $values = json_decode($this->value, true);
        if (empty($values)) {
            return null;
        }

        return implode("\n", $values);
    }
}
