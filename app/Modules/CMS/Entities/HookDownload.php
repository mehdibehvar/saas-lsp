<?php

namespace App\Modules\CMS\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HookDownload extends Model
{
    use HasFactory, SoftDeletes;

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
}
