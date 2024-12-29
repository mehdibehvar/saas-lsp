<?php

namespace App\Core\Term\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RemoveDuplicateTermmables extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'termmables:remove-duplicates';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove duplicate entries from the termmables table';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle() 
    {
        DB::statement("
            DELETE t1 FROM termmables t1
            INNER JOIN termmables t2 
            WHERE 
                t1.id < t2.id AND 
                t1.entity_id = t2.entity_id AND 
                t1.entity_type = t2.entity_type AND 
                t1.term_id = t2.term_id AND 
                t1.term_type = t2.term_type
        ");

        $this->info('Duplicate entries removed successfully.');

        return Command::SUCCESS;
    }
}
