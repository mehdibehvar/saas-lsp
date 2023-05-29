<?php

namespace App\Modules\Migration\DataMigrator;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class TermsDataMigrator extends Command
{
    protected $signature = 'migrate:terms';

    protected $description = 'Migrate all terms\' data from old schema to the new one ';

    public function handle()
    {
        $this->info("Started migrating terms data\n");
        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output);
        $progressBarStepDependsOTermsCount = DB::connection('migration_source_db')->table('lo7l_terms')->count();
        $progressBar->start($progressBarStepDependsOTermsCount);
        $this->info("\n");

        $this->startMigration($progressBar);

        $progressBar->finish();

        $this->info("\n");
        $this->info("Terms data migrated successfully\n");
    }

    public function startMigration(&$progressBar): void
    {
        DB::connection('migration_source_db')->table('lo7l_terms')->orderBy('id')->chunk(100, function ($terms) use ($progressBar) {
            foreach ($terms as $term) {
                $termMeta = DB::connection('migration_source_db')->table('lo7l_termmeta')->where('term_id', $term->term_id)->get();

                $term = $this->mapOldSchemaToNew($term, $termMeta);

                $this->persistDataToNewSchema($term);

                $progressBar->advance();
            }
        });
    }

    public function mapOldSchemaToNew($term, $termMeta): array
    {
        return [

        ];
    }

    public function persistDataToNewSchema($comment): void
    {
        DB::table('core_terms')->insertOrIgnore($comment);
    }
}
