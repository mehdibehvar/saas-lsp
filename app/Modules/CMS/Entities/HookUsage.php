<?php

namespace App\Modules\CMS\Entities;

use App\Core\General\Utilities\URLTools;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HookUsage extends BaseModel
{
    use HasFactory;

    protected $table = 'cms_hook_usages';

    protected $guarded = [];

    public static function log(Hook $hook, string $url): ?HookUsage
    {
        if (!URLTools::isUrl($url)) {
            return null;
        }

        return HookUsage::query()->firstOrCreate([
            'hook_id' => $hook->id,
            'url'     => $url,
        ]);
    }

    public function hook(): BelongsTo
    {
        return $this->belongsTo(Hook::class);
    }
}
