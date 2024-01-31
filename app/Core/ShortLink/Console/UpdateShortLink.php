<?php

namespace App\Core\ShortLink\Console;

use App\Core\ShortLink\Entities\ShortLink;
use App\Modules\CMS\Entities\Hook;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;

class UpdateShortLink extends Command
{

    protected $signature = 'shortlink:update {entity}';

    protected $description = 'Update short links of a model';

    public function handle()
    {
        $entity = $this->argument('entity');
        $entity = $this->getEntityClass($entity);
        if(!$entity){
            $this->error('entity namespace is invalid');
        }

        ShortLink::query()
            ->where('entity_type', $entity)
            ->orderBy('id')
            ->chunk(10, function ($shortLinks){
                foreach ($shortLinks as $shortLink){

                }
            });
    }

    private function getEntityClass(string $entity): ?Model
    {
        return [
            Hook::class => (new Hook)->getMorphClass(),
        ][$entity] ?? null;
    }
}
