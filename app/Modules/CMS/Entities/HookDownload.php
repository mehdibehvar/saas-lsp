<?php

namespace App\Modules\CMS\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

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

    public function setReferrersAttribute($value)
    {
        $this->attributes['referrers'] = json_encode(array_merge($this->referrers, [$value]));
    }

    public function hook(): BelongsTo
    {
        return $this->belongsTo(Hook::class);
    }
}
