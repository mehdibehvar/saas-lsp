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

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Concerns\AsPivot;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @property int    $workflow_ordination_id
 * @property int    $entity_id
 * @property string $entity_type
 */
class WorkflowDedicatedOwner extends BaseModel
{
    use AsPivot;

    public const TABLE = 'bpms_workflow_dedicated_followers';

    public $incrementing = false;

    public $table = self::TABLE;

    protected $guarded = [];

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }

    public function workflowOrdination(): BelongsTo
    {
        return $this->belongsTo(WorkflowOrdination::class, 'workflow_ordination_id');
    }
}
