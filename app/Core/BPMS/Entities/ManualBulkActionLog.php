<?php

declare(strict_types=1);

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

namespace App\Core\BPMS\Entities;

use App\Core\User\Entities\User;
use App\Models\BaseModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property int $manual_bulk_action_id
 * @property Carbon $created_at
 * @property User $user
 * @property ManualBulkAction $manualBulkAction
 *
 */
class ManualBulkActionLog extends BaseModel
{
    protected $table = 'bpms_manual_bulk_action_logs';

    protected $guarded = ['id'];

    public const UPDATED_AT = null;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function manualBulkAction(): BelongsTo
    {
        return $this->belongsTo(ManualBulkAction::class);
    }
}
