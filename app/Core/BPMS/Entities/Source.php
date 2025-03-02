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

use App\Core\BPMS\Database\Factories\SourceFactory;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int                                  $id
 * @property string                               $title
 * @property string                               $description
 * @property bool                                 $is_manually
 * @property Carbon                               $deleted_at
 * @property \Illuminate\Support\Collection<Task> $tasks
 */
class Source extends BaseModel
{
    use SoftDeletes;
    use HasFactory;

    protected $table = 'bpms_task_sources';

    protected $guarded = ['id'];

    public $timestamps = false;

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function newFactory(): SourceFactory
    {
        return SourceFactory::new();
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'source_id');
    }
}
