<?php

use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Jobs\CreateEmployeeForUserJob;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $position = Position::query()
            ->where('name_en', 'user')
            ->first();

        User::query()
            ->whereDoesntHave('employee')
            ->chunk(1000, function ($users) use ($position) {
            foreach ($users as $user) {
                CreateEmployeeForUserJob::dispatch($user, $position);
                echo '-';
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
};
