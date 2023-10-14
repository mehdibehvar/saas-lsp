<?php

namespace App\Modules\LMS\Faculty\Console;

use App\Core\User\Entities\User;
use App\Modules\LMS\Faculty\Entities\Faculty;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;
use Illuminate\Console\Command;

class UpdateFacultyMembersUsername extends Command
{
    protected $signature = 'faculty:update-username';

    protected $description = 'Update all faculties\' username';

    public function handle()
    {
        $this->info("Started updating faculty members username\n");
        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output);
        $facultiesCount = Faculty::count();
        $progressBar->start($facultiesCount);
        $this->info("\n");

        $this->start($progressBar);

        $progressBar->finish();

        $this->info("\n");
        $this->info("All comments' stars updated");
    }

    public function start(&$progressBar)
    {
        Faculty::query()
            ->orderBy('id')
            ->chunk(100, function ($faculties) use ($progressBar) {
                foreach ($faculties as $faculty) {
                    $this->updateUsername($faculty);

                    $progressBar->advance();
                }
            });
    }

    public function updateUsername(Faculty $faculty)
    {
        $facultyAsOldUser = DB::connection('migration_source_db')
            ->table('lo7l_users')
            ->find($faculty->user_id);

        if (!$facultyAsOldUser) {
            return;
        }

        $user = User::query()->where('username', $facultyAsOldUser->user_login)->first();
        if ($user) {
            return;
        }

        if (!$user->username) {
            User::query()
                ->where('id', $faculty->user_id)
                ->update([
                    'username' => $facultyAsOldUser->user_login,
                ]);
        }
    }
}
