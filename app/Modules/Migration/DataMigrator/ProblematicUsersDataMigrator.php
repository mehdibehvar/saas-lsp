<?php

namespace App\Modules\Migration\DataMigrator;

use App\Modules\LMS\Enrollment\Entities\Enrollment;
use Illuminate\Support\Facades\DB;

class ProblematicUsersDataMigrator extends UserDataMigrator
{

    protected $signature = 'migrate:problematic-users';

    protected $description = 'Migrate all problematic users\' data from old schema to the new one';

    public function handle()
    {
        $this->migrateProblematicUsers();
    }

    public function migrateProblematicUsers()
    {
        DB::connection('migration_source_db')
            ->table('7learn_temp_users')
            ->orderBy('ID')
            ->chunk(100, function ($users) {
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

}
