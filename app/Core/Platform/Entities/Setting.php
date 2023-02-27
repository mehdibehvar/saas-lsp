<?php

namespace App\Core\Platform\Entities;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = 'core_settings';
    protected $perPage = 20;
    protected $guarded = [];


    public function getSettingPayloadAttribute(): object|null
    {
        return json_decode($this->attributes['payload']);
    }

    public function getSettingOptionsAttribute(): object|null
    {
        return json_decode($this->attributes['options']);
    }
}
