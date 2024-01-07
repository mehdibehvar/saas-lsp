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

namespace App\Modules\CMS\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class HookDownload extends Model
{
    use HasFactory;

    protected $table = 'cms_hook_downloads';

    protected $fillable = [
        'hook_id',
        'user_id',
        'new_user',
        'name',
        'email',
        'mobile',
        'count',
        'referrers',
    ];

    protected $casts = [
        'referrers' => 'array',
    ];

    public function updateDownloadCount(int $count, string $page): self
    {
        $this->count     = ++$this->count;
        $this->referrers = [
            'page' => $page,
            'date' => Carbon::now()->format('Y-m-d H:i:s'),
        ];

        return $this;
    }

    public function setReferrersAttribute($value): void
    {
        $this->attributes['referrers'] = json_encode(array_merge($this->referrers, [$value]));
    }

    public function hook(): BelongsTo
    {
        return $this->belongsTo(Hook::class);
    }
}
