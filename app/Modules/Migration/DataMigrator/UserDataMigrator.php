<?php

namespace App\Modules\Migration\DataMigrator;

use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use Carbon\Carbon;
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
//        $this->migrateProblematicUsers();
        $this->migrateUsers();
    }

    public function migrateUsers()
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

    public function migrateProblematicUsers()
    {
        DB::connection('migration_source_db')->table('7learn_temp_users')->orderBy('ID')->chunk(100, function ($users) {
            foreach ($users as $user) {
                $enrollment = Enrollment::where('user_id', $user->ID)->first();
                if (!is_null($enrollment)) {
                    dd($user);
                }

                $teacher = DB::connection('migration_source_db')
                    ->table('products')
                    ->where('teacher_id', $user->ID)
                    ->orWhere('teacher2_id', $user->ID)
                    ->orWhere('teacher3_id', $user->ID)
                    ->first();

                if (!is_null($teacher)) {
                    $userMeta = DB::connection('migration_source_db')->table('lo7l_usermeta')->where('user_id', $user->ID)->get();

                    $user = $this->mapOldSchemaToNew($user, $userMeta);

                    $this->persistDataToNewSchema($user);
                }
            }
        });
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
        return [
            'id' => $user->ID,
            'email' => $user->user_email,
            'code' => User::generateCodeWithId($user->ID),
            'display_name' => $user->display_name,
            'password' => md5($user->user_pass),
            'real_name' => sprintf("%s %s", $userMeta->where('meta_key', 'first_name')->first()?->meta_value ?? '', $userMeta->where('meta_key', 'last_name')->first()?->meta_value ?? ''),
            'mobile' => $userMeta->where('meta_key', 'u_mobile')->first()?->meta_value ?? null,
            'created_at' => Carbon::parse($user->user_registered),
        ];
    }

    public function persistDataToNewSchema($user): void
    {
        try {
            DB::table('users')->insert($user);
        } catch (\Illuminate\Database\QueryException $e) {
            if (DB::table('users')->where('email', $user['email'])->count() >= 1) {
                $currentUser = DB::table('users')->find($user['id']);
                if (!$currentUser) {
                    DB::table('users')->insert([
                        'id' => $user['id'],
                        'display_name' => $user['display_name'],
                        'password' => $user['password'],
                        'real_name' => $user['real_name'],
                        'created_at' => $user['created_at'],
                    ]);
                }


                //TODO:Undo comments
//                DB::table('users')->where('id', $user['id'])->update([
//                    'id' => $user['id'],
//                    'email' => $user['email'],
//                    'mobile' => $user['mobile'],
//                    'code' => $user['code'],
//                    'display_name' => $user['display_name'],
//                    'password' => $user['password'],
//                    'real_name' => $user['real_name'],
//                    'created_at' => $user['created_at'],
//                ]);
            } else if (DB::table('users')->where('mobile', $user['mobile'])->count() >= 1) {

                $currentUser = DB::table('users')->find($user['id']);
                if (!$currentUser) {
                    unset($user['mobile'], $user['email'], $user['code']);
                    DB::table('users')->insert($user);
                }

            }
        }
    }
}
