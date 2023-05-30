<?php

namespace App\Modules\Migration\DataMigrator;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class UserRequestDataMigrator extends Command
{
    protected $signature = 'migrate:user-requests';

    protected $description = 'Migrate all user requests data from old schema to the new one ';

    public function handle()
    {
        $this->info("Started migrating user requests data\n");
        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output);
        $progressBarStepDependsOnUserRequestsCount = DB::connection('migration_source_db')->table('user_requests')->count();
        $progressBar->start($progressBarStepDependsOnUserRequestsCount);
        $this->info("\n");

        $this->startMigration($progressBar);

        $progressBar->finish();

        $this->info("\n");
        $this->info("User requests data migrated successfully\n");
    }

    public function startMigration(&$progressBar): void
    {
        DB::connection('migration_source_db')->table('user_requests')->orderBy('id')->chunk(100, function ($userRequests) use ($progressBar) {
            foreach ($userRequests as $userRequest) {
                $userRequest = $this->mapOldSchemaToNew($userRequest);

                $this->persistDataToNewSchema($userRequest);

                $progressBar->advance();
            }
        });
    }

    public function mapOldSchemaToNew($userRequest): array
    {
        return [
            'id' => $userRequest->id,
            'type' => $userRequest->type,
            'user_id' => $userRequest->user_id,
            'product_id' => $userRequest->product_id,
            'title' => $userRequest->title,
            'description' => $userRequest->description,
            'payment_plan_id' => $userRequest->payment_plan_id,
            'status' => $userRequest->status,
            'rate' => $userRequest->rate,
            'response' => $userRequest->response,
            'responded_by' => $userRequest->responded_by,
            'responded_at' => $userRequest->responded_at,
            'expires_at' => $userRequest->expires_at,
            'created_at' => $userRequest->created_at,
            'updated_at' => $userRequest->updated_at,
        ];
    }

    public function persistDataToNewSchema($product): void
    {
        try {
            DB::table('user_requests')->insertOrIgnore($product);
        } catch (\Exception $exception) {
            dd($exception->getMessage());
        }
    }
}
