<?php

namespace App\Modules\CMS\Entities;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HookUsage extends BaseModel
{
    use HasFactory;

    protected $table = 'cms_hook_usages';

    protected $guarded = [];

    public static function hasUrl(int $hookId, string $url): bool
    {
        return self::query()
            ->where('hook_id', $hookId)
            ->where('url', $url)
            ->exists();
    }

    public function hook(): BelongsTo
    {
        return $this->belongsTo(Hook::class);
    }
}
