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
        DB::connection('migration_source_db')->table('lo7l_terms')->orderBy('term_id')->chunk(100, function ($terms) use ($progressBar) {
            foreach ($terms as $term) {
                $termMeta = DB::connection('migration_source_db')->table('lo7l_termmeta')->where('term_id', $term->term_id)->get();
                $termTaxonomy = DB::connection('migration_source_db')->table('lo7l_term_taxonomy')->where('term_id', $term->term_id)->get();
                $termRelationship = DB::connection('migration_source_db')->table('lo7l_term_relationships')
                    ->whereIn('term_taxonomy_id', $termTaxonomy->pluck('term_taxonomy_id')->toArray())
                    ->get();

                $term = $this->mapOldSchemaToNew($term, $termMeta, $termTaxonomy, $termRelationship);

                $this->persistDataToNewSchema($term);

                $progressBar->advance();
            }
        });
    }

    public function mapOldSchemaToNew($term, $termMeta, $termTaxonomy, $termRelationship)
    {
        //TODO: Modules, related_keywords,
        foreach ($termTaxonomy as $taxonomy) {
            return [
                'id' => $term->term_id,
                'type' => $this->convertWordpressTermType($taxonomy->taxonomy),
                'slug' => $term->slug,
                'name_en' => $term->name,
                'name_fa' => $term->name,
                'parent_id' => $taxonomy->parent,
            ];
        }
    }

    public function persistDataToNewSchema($comment): void
    {
        try {
            DB::table('core_terms')->insertOrIgnore($comment);
        } catch (\Exception $exception) {
            dd($exception->getMessage());
        }
    }

    public function convertWordpressTermType($type): string
    {
        //TODO: shopcats, toolcats, codecats
        return match ($type) {
            'category', 'link_category', 'categ', 'dwqa-question_category' => 'category',
            'post_tag',
            'topic-tag',
            'shopcats',
            'slide_cat',
            'codecats',
            'toolcats',
            'nav_menu',
            'newscat',
            'dwqa-question_tag',
            'qmn_log_type' => 'tag',
        };
    }
}
