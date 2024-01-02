<?php

namespace App\Modules\CMS\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HookDownload extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'cms_hook_downloads';

    protected $casts = [
        'referrers' => 'array',
    ];
}
