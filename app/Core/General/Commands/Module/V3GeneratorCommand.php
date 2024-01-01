<?php

declare(strict_types=1);

namespace App\Core\General\Commands\Module;

use App\Core\Platform\EntitiesMap\Services\FetchEntitiesMapService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class V3GeneratorCommand extends Command
{
    protected $signature = 'generate:v3 
    {--e|exclude=* : Array of namespace module or entity for exclude generate}
    {--i|include=* : Array of namespace module or entity for include generate}
    {--f|force : Generate force if already exist.}
    {--cl|client : Generate files for client.}
    {--ad|admin : Generate files for admin.}
    {--rep|repository : Generate repository.}
    {--con|controller : Generate controller.}
    {--tra|transformer : Generate transformer.}';

    protected $description = 'Generate all base v3 for modules.';

    public function handle(): int
    {
        $excludes = $this->option('exclude');
        $includes = $this->option('include');

        $entities = FetchEntitiesMapService::handle($includes, $excludes);

        foreach ($entities as $entity) {
            Artisan::call('make:v3', [
                'model' => $entity['namespace'],
                '--force' => $this->option('force'),
                '--client' => $this->option('client'),
                '--admin' => $this->option('admin'),
                '--repository' => $this->option('repository'),
                '--controller' => $this->option('controller'),
                '--transformer' => $this->option('transformer'),
            ]);
        }

        return Command::SUCCESS;
    }
}
