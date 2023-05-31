<?php

namespace App\Modules\Migration\DataMigrator;

use App\Core\User\Entities\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class UserDataMigrator extends Command
{
    protected $signature = 'migrate:users';

    protected $description = 'Migrate all users\' data from old schema to the new one';

    public function handle()
    {
        $this->info("Started migrating users data\n");
        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output);
        $usersCount = DB::connection('migration_source_db')->table('lo7l_users')->count();
        $progressBar->start($usersCount);
        $this->info("\n");

        $this->startMigration($progressBar);

        $progressBar->finish();

        $this->info("\n");
        $this->info("Users data migrated successfully\n");
    }

    public function startMigration(&$progressBar): void
    {
        DB::connection('migration_source_db')->table('lo7l_users')->orderBy('ID')->chunk(100, function ($users) use ($progressBar) {
            foreach ($users as $user) {
                $userMeta = DB::connection('migration_source_db')->table('lo7l_usermeta')->where('user_id', $user->ID)->get();

                $user = $this->mapOldSchemaToNew($user, $userMeta);

                $this->persistDataToNewSchema($user);

                $progressBar->advance();
            }
        });
    }

    public function mapOldSchemaToNew($user, $userMeta): array
    {
        //TODO: Generate random password
        return [
            'id' => $user->ID,
            'email' => $user->user_email,
//            'code' => User::generateCode(),
            'display_name' => $user->display_name,
            'password' => md5($user->user_pass),
            'real_name' => sprintf("%s %s", $userMeta->where('meta_key', 'first_name')->first()?->meta_value ?? '', $userMeta->where('meta_key', 'last_name')->first()?->meta_value ?? ''),
            'mobile' => $userMeta->where('meta_key', 'u_mobile')->first()?->meta_value ?? null,
            'created_at' => $user->user_registered,
        ];
    }

    public function persistDataToNewSchema($user): void
    {
        try {
            DB::table('users')->insertOrIgnore($user);
        } catch (\Exception $exception) {
            dd($exception->getMessage());
        }
    }
}
