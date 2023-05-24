<?php

namespace App\Modules\Migration\DataMigrator;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class ProductsDataMigrator extends Command
{
    protected $signature = 'migrate:products';

    protected $description = 'Migrate all products\' data from old schema to the new one ';

    public function handle()
    {
        $this->info("Started migrating products data\n");
        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output);
        $progressBarStepDependsOnProductsCount = DB::connection('migration_source_db')->table('products')->count();
        $progressBar->start($progressBarStepDependsOnProductsCount);
        $this->info("\n");

        $this->startMigration($progressBar);

        $progressBar->finish();

        $this->info("\n");
        $this->info("Products data migrated successfully\n");
    }

    public function startMigration(&$progressBar): void
    {
        DB::connection('migration_source_db')->table('products')->get()->each(function ($product) use ($progressBar) {
            $product = $this->mapProductOldSchemaToNew($product);

            //            $this->persistDataToNewSchema($product);

//            $this->writeLog();

            $progressBar->advance();
        });
    }

    public function mapProductOldSchemaToNew($product): array
    {
        return [
            'title' => $product->title,
        ];
    }

    public function persistDataToNewSchema($product): void
    {
        DB::table('lms_products')->insert($product);
    }

    public function writeLog()
    {

    }
}
