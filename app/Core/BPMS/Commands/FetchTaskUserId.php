<?php

namespace App\Core\BPMS\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FetchTaskUserId extends Command
{
    protected $signature = 'task:fetch-user-id';

    protected $description = 'Matching task user id';

    public function handle()
    {
        $this->info(' ');
        $this->info('Starting ...');

        $affectedRows = DB::update("
            UPDATE bpms_tasks
            INNER JOIN users
                on (
                    bpms_tasks.email = users.email
                    and bpms_tasks.email is not null
                    and bpms_tasks.email != ''
                )
                SET bpms_tasks.user_id = users.id
                WHERE bpms_tasks.user_id is null;
        ");

        $affectedRows += DB::update("
            UPDATE bpms_tasks
            INNER JOIN users
                on (
                    bpms_tasks.mobile = users.mobile
                    and bpms_tasks.mobile is not null
                    and bpms_tasks.mobile != ''
                )
                SET bpms_tasks.user_id = users.id
                WHERE bpms_tasks.user_id is null;
        ");

        $this->warn("$affectedRows task was updated.");
        $this->info('DONE!');
    }
}
