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
        $termsCount = DB::connection('migration_source_db')->table('lo7l_term_taxonomy')->whereIn('taxonomy', ['category', 'post_tag'])->count();
        $progressBar->start($termsCount);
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
                $termTaxonomy = DB::connection('migration_source_db')->table('lo7l_term_taxonomy')
                    ->where('term_id', $term->term_id)
                    ->whereIn('taxonomy', ['category', 'post_tag'])
                    ->get();
                $termRelationship = DB::connection('migration_source_db')->table('lo7l_term_relationships')
                    ->whereIn('term_taxonomy_id', $termTaxonomy->pluck('term_taxonomy_id')->toArray())
                    ->get();

                if (empty($termTaxonomy->toArray())) {
                    continue;
                }

                $term = $this->mapOldSchemaToNew($term, $termMeta, $termTaxonomy, $termRelationship);

                $this->persistDataToNewSchema($term);

                $progressBar->advance();
            }
        });
    }

    public function mapOldSchemaToNew($term, $termMeta, $termTaxonomy, $termRelationship)
    {
        foreach ($termTaxonomy as $taxonomy) {
            return [
                'id' => $term->term_id,
                'type' => $this->convertWordpressTermType($taxonomy->taxonomy),
                'slug' => $term->slug,
                'name_en' => str_contains($term->slug, '-') ? str_replace('-', ' ', $term->slug) : $term->slug,
                'name_fa' => $term->name,
                'parent_id' => ($taxonomy->parent == 0) ? null : $taxonomy->parent,
                'related_keywords' => $this->convertDescriptionToRelatedKeywords($taxonomy->description),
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
        return match ($type) {
            'category' => 'category',
            'post_tag' => 'tag',
        };
    }

    public function convertDescriptionToRelatedKeywords($description)
    {
        if (is_null($description) or empty($description)) {
            return null;
        }

        $relatedKeywords = explode('|', $description);

        return json_encode($relatedKeywords);
    }
}
