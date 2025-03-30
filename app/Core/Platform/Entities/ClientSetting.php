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

namespace App\Core\Platform\Entities;

use App\Core\Platform\Database\Factories\ClientSettingFactory;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

/**
 * @property int $id
 * @property string $key
 * @property string $value
 * @property int $creator_id
 * @property int $last_updater_id
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon|null $deleted_at
 *
 * @property-read User $creator
 * @property-read User $lastUpdater
 */
class ClientSetting extends BaseModel
{
    use SoftDeletes,HasFactory;

    protected $table = 'core_client_settings';

    protected $guarded = [
        'last_updater_id',
        'creator_id',
    ];

    protected static function newFactory()
    {
        return ClientSettingFactory::new();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function lastUpdater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'last_updater_id');
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(static function ($model): void {
            $userId                 = Auth::id();
            $model->creator_id      = $userId;
            $model->last_updater_id = $userId;
        });

        static::updating(static function ($model): void {
            $model->last_updater_id = Auth::id();
        });
    }
}
