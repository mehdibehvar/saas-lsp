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
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property int $workflow_id
 * @property array $filters
 * @property int $record_count
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property User $user
 * @property Workflow $workflow
 *
 * * Accessor
 * * @property string filePath
 */
class WorkflowExport extends BaseModel
{
    protected $table = 'bpms_workflow_exports';

    protected $guarded = ['id'];

    protected $casts = [
        'filters' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function workflow(): BelongsTo
    {
        return $this->belongsTo(Workflow::class);
    }

    protected function filePath(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                return 'workflow_export/'.md5((string) $this->id).'_'.$this->created_at->format('Y-m-d').'.xlsx';
            },
        );
    }
}
