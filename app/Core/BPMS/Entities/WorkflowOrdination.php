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

namespace App\Core\BPMS\Entities;

use App\Core\BPMS\Enums\WorkflowOrdinationType;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Modules\HR\Shared\Entities\Position;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Concerns\AsPivot;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int                    $id
 * @property int                    $workflow_id
 * @property int                    $user_id
 * @property int                    $position_id
 * @property WorkflowOrdinationType $ordination_type
 * @property Carbon                 $created_at
 * @property Carbon                 $updated_at
 */
class WorkflowOrdination extends BaseModel
{
    use AsPivot;

    protected $guarded = ['id'];

    protected $table = 'bpms_workflow_ordinations';

    protected $casts = [
        'type' => WorkflowOrdinationType::class,
    ];

    public function dedicatedOwners(): HasMany
    {
        return $this->hasMany(WorkflowDedicatedOwner::class, 'workflow_ordination_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class, 'position_id');
    }

    public function workflow(): BelongsTo
    {
        return $this->belongsTo(Workflow::class, 'workflow_id');
    }
}
