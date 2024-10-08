<?php

namespace App\Console\Commands;

use App\Services\Cache\CollectCacheModel;
use Illuminate\Console\Command;
use Illuminate\Support\Arr;

class ClearModelCacheCommand extends Command
{
    protected $signature = 'model-cache:clear {model?}';

    protected $description = 'clear cache filed in model';

    public function __construct(private CollectCacheModel $collectCacheModel)
    {
        parent::__construct();
    }

    public function handle()
    {
       $models = $this->collectCacheModel->getAllModelListen();
       $models = array_unique(Arr::flatten($models));

       $argument = $this->argument('model');
       if ($argument && in_array($argument, $models)) {
            $models = [$argument];
       }

        $progressBar = $this->output->createProgressBar(count($models));
        $progressBar->start();

        foreach ($models as $model) {
            (new $model)->clearCache();
            $this->output->info("$model clear cache field");
            $progressBar->advance();
        }

        $progressBar->finish();

        return Command::SUCCESS;
    }
}
