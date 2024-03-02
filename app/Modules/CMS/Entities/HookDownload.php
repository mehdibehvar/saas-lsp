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

namespace App\Modules\CMS\Entities;

use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\BaseModel;

class HookDownload extends BaseModel
{
    use HasFactory;

    protected $table = 'cms_hook_downloads';

    protected $guarded = [];

    protected $casts = [
        'referrers' => 'array',
    ];

    public array $protectedFields = [
        'mobile',
        'email',
        'name',
    ];

    public function referrers(): Attribute
    {
        return new Attribute(
            get: fn() => json_decode(($this->attributes['referrers'] ?? ''), true) ?? [],
            set: fn(array $value) => $this->attributes['referrers'] = json_encode(array_merge($this->referrers ?? [], [$value]))
        );
    }

    public function hook(): BelongsTo
    {
        return $this->belongsTo(Hook::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
