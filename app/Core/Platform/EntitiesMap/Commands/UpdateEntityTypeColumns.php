<?php

namespace App\Core\Platform\EntitiesMap\Commands;

ini_set('memory_limit', '-1');

use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UpdateEntityTypeColumns extends Command
{
    protected $signature = 'entities:updateTypes';

    protected $description = 'Register or update entities map into database';

    public function handle()
    {
        $this->info(' ');
        $this->info('Starting ...');

        $map = EntitiesMap::query()->pluck('table_name', 'namespace')->toArray();
        // add custom types to map
        $map = array_merge($map, [
            'product' => 'lms_products',
            'Persona' => 'core_personas',
            'persona' => 'core_personas',
            'Section' => 'hlms_sections',
            'section' => 'hlms_sections',
            'ProductItem' => 'lms_product_items',
            'App\\Modules\\CMS' => 'cms_posts'
        ]);
        $allTablesHasEntityTypeColumns = array_column(
            DB::select("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE COLUMN_NAME = 'entity_type'"),
            'TABLE_NAME'
        );

        foreach ($allTablesHasEntityTypeColumns as $tableName) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }
            $types = DB::table($tableName)->select('entity_type')
                ->groupBy('entity_type')->pluck('entity_type')->toArray();
            $types = array_filter($types);

            if (empty($types)) {
                continue;
            }

            foreach ($types as $type) {
                // If type is valid.
                if (array_search($type, $map)) {
                    continue;
                }

                if (!isset($map[$type])) {
                    $this->warn("'$type' entity_type from $tableName not in map.");
                    continue;
                }

                $newType = $map[$type];
                DB::table($tableName)->where('entity_type', '=', $type)
                    ->update(['entity_type' => $newType]);
            }
        }

        $this->warn(' ');
        $this->warn('If entity_type not exists in the map, please add it to the map in UpdateEntityTypeColumns:22');
        $this->info('DONE!');
    }
}
