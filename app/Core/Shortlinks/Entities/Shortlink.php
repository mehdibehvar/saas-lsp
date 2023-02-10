<?php

namespace App\Core\Shortlinks\Entities;

use App\Core\Shortlinks\Facades\Link;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use App\Core\User\Entities\User;

/**
 * @property int $id
 * @property int $zaya_id
 * @property string $url
 * @property string $short_url
 * @property int $domain_id
 * @property string $entity_type
 * @property int $entity_id
 * @property int $created_by
 * @property int $clicks
 */
class Shortlink extends Model
{
    protected $guarded = [];

    public static function new($url, int $created_by = null, array $data = [], Model $entity = null): self
    {
        $data = array_merge(['url' => $url], $data);
        $link = Link::create($data);
        $linkData = $link['data'];

        $shortlink = new self;
        $shortlink->id = $linkData['alias'];
        $shortlink->zaya_id = $linkData['id'];
        $shortlink->url = $linkData['url'];
        $shortlink->short_url = $linkData['short_url'];
        $shortlink->domain_id = $linkData['domain'];
        $shortlink->created_by = $created_by;
        $entity && $shortlink->entity()->associate($entity);
        $shortlink->save();

        return $shortlink;
    }

    public static function edit(self $shortlink, $url, array $data = null, Model $entity = null)
    {
        $data = array_merge(['url' => $url], $data);
        Link::update($shortlink->zaya_id, $data);
        $link = Link::detail($shortlink->zaya_id);
        $linkData = $link['data'];

        $shortlink->id = $linkData['alias'];
        $shortlink->zaya_id = $linkData['id'];
        $shortlink->url = $linkData['url'];
        $shortlink->short_url = $linkData['short_url'];
        $shortlink->domain_id = $linkData['domain'];
        $entity && $shortlink->entity()->associate($entity);
        $shortlink->save();

        return $shortlink;
    }

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
