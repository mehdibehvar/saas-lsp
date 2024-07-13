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

namespace App\Core\Notify\Entities;

use App\Core\BPMS\Entities\Task;
use App\Core\Notify\Enums\SmsCodeTargetEvent;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;

class SmsCode extends BaseModel
{
    use SoftDeletes;
    protected $table = 'notification_sms_codes';

    protected $guarded = ['id'];

    protected $casts = [
      'target_event' => SmsCodeTargetEvent::class
    ];


    public function assignedTasksCount():Attribute
    {
        return Attribute::make(
          get: function($value,array $attributes){
              return Task::whereJsonContains('payload->notification_sms_code_id',$attributes['id'])
                  ->count();
            }
        );
    }
    public function entity(): MorphTo
    {
        return $this->morphTo('entity', 'entity_type', 'entity_id');
    }
}
