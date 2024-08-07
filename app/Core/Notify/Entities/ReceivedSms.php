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

use App\Models\BaseModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int    $id
 * @property string $code_id
 * @property string $provider
 * @property string $message
 * @property string $sender
 * @property string $receptor
 *
 * Dates
 * @property Carbon $received_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * Relations
 * @property SmsCodeConfig $codeConfig
 */
class ReceivedSms extends BaseModel
{
    protected $table = 'notify_received_sms';

    protected $guarded = ['id'];

    protected $casts = [];

    protected $dates = ['received_at'];

    public function codeConfig(): BelongsTo
    {
        return $this->belongsTo(SmsCodeConfig::class, 'code_id');
    }
}
