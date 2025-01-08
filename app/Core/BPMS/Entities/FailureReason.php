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

use App\Core\BPMS\Database\Factories\FailureReasonFactory;
use App\Core\BPMS\Database\Factories\TaskFactory;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int              $id
 * @property int              $workflow_id
 * @property string           $reason
 * @property Workflow         $workflow
 * @property Collection<Task> $tasks
 */
class FailureReason extends BaseModel
{
    use HasFactory;

    protected $table = 'bpms_workflow_failure_reasons';

    protected $guarded = ['id'];

    public function workflow(): BelongsTo
    {
        return $this->belongsTo(Workflow::class, 'workflow_id');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'failure_reason_id');
    }

    protected static function newFactory(): FailureReasonFactory
    {
        return FailureReasonFactory::new();
    }
}
