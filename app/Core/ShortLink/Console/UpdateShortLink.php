<?php

namespace App\Core\ShortLink\Console;

use App\Core\General\Utilities\UrlParser;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use App\Core\ShortLink\Entities\AddShortLinkToEntity;
use App\Core\ShortLink\Entities\ShortLink;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Utilities\DomainUtility;
use App\Core\ShortLink\Utilities\EntitiesUtility;
use App\Core\ShortLink\Utilities\EventsUtility;
use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Entities\Post;
use App\Modules\HLMS\Entities\Course;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\Support\Entities\Topic;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;

class UpdateShortLink extends Command
{
    use AddShortLinkToEntity;

    protected $signature = 'shortlink:update {entity}';

    protected $description = 'Update short links of a model';

    private string $postMorphClass;
    private string $hookMorphClass;
    private string $productMorphClass;
    private string $courseMorphClass;
    private string $topicMorphClass;

    public function __construct()
    {
        $this->postMorphClass       = (new Post())->getMorphClass();
        $this->hookMorphClass       = (new Hook())->getMorphClass();
        $this->productMorphClass    = (new Product())->getMorphClass();
        $this->courseMorphClass     = (new Course())->getMorphClass();
        $this->topicMorphClass      = (new Topic())->getMorphClass();
    }

    public function handle()
    {
        $entity = $this->argument('entity');
        $entity = $this->getEntityClass($entity);
        if(!$entity){
            $this->error('entity namespace is invalid');
        }

        ShortLink::query()
            ->with(['entity'])
            ->where('entity_type', $entity)
            ->orderBy('id')
            ->chunk(10, function ($shortLinks){
                foreach ($shortLinks as $shortLink){
                    $this->forceUpdate($shortLink);
                }
            });
    }

    private function forceUpdate(ShortLink $shortLink)
    {
        $shortLink = EntitiesUtility::findShortLink($shortLink->entity);
        $url = $this->getUrl($shortLink->entity);

        $data = $this->prepareData($url, $shortLink->entity);
        $this->emptyColumn($entity);
        $this->updateShortLink($shortLink, $data);
        $this->addEntityToShortLink($entity, $shortLink);
    }

    private function getEntityClass(string $entity): ?Model
    {
        return [
            Hook::class => (new Hook)->getMorphClass(),
        ][$entity] ?? null;
    }

    private function getUrl($entity): string
    {
        return match ($entity) {
            $this->postMorphClass => UrlParser::parse(
                $entity,
                setting('post_url_variabled')
            ),
            $this->hookMorphClass => UrlParser::parse(
                $entity,
                setting('hook_url_variabled')
            ),
            $this->productMorphClass => UrlParser::parse(
                $entity,
                setting('lms_product_url_variabled')
            ),
            $this->courseMorphClass => UrlParser::parse(
                $entity,
                setting('hlms_course_url_variabled')
            ),
            $this->topicMorphClass => UrlParser::parse(
                $entity,
                setting('support_topic_url_variabled')
            ),
        };
    }

    private function prepareData($url, $entity): LinkData
    {
        $defaultDomain = DomainUtility::getDefault();

        return (new LinkData($url))
            ->setSlug($this->getEntitySlug($entity))
            ->setEntityType($entity->getMorphClass())
            ->setEntityId($entity->getKey())
            ->setDomainId($defaultDomain?->id);
    }

    private function getEntitySlug($entity): ?string
    {
        return match (\get_class($entity)) {
            $this->postMorphClass => 'p' . base_convert((string)$entity->id, 10, 32),
            $this->productMorphClass => 'c' . base_convert((string)$entity->id, 10, 32),
            $this->courseMorphClass => 'h' . base_convert((string)$entity->id, 10, 32),
            $this->topicMorphClass => 't' . base_convert((string)$entity->id, 10, 32),
            $this->hookMorphClass  => 'f' . base_convert(((string)$entity->id), 10, 32),
        };
    }
}
