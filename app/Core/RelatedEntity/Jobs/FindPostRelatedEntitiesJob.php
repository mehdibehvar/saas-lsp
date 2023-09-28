<?php

namespace App\Core\RelatedEntity\Jobs;

use App\Core\RelatedEntity\Entities\RelatedEntity;
use App\Modules\CMS\Entities\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class FindPostRelatedEntitiesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public Post           $post,
        public ?RelatedEntity $relatedEntity = null
    )
    {
    }


    public function handle(): void
    {
        $categoryIds = $this->post->terms->where('type', 'category')->pluck('id')->toArray();

        $relatedPostEntities = DB::table('termmables')
            ->where('entity_type', $this->post->getMorphClass())
            ->where('entity_id', '!=', $this->post->id)
            ->where('term_type', 'category')
            ->whereIn('term_id', $categoryIds)
            ->take(10)
            ->pluck('entity_id')
            ->unique()
            ->toArray();

        if (is_null($this->relatedEntity)) {
            RelatedEntity::new(
                get_class($this->post),
                $this->post->id,
                get_class($this->post),
                array_values($relatedPostEntities),
            )->save();
        } else {
            $this->relatedEntity
                ->updateRelatedEntity(get_class($this->post), array_values($relatedPostEntities))
                ->save();
        }
    }
}
