<?php

use App\Core\User\Entities\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', '0');

        $userSlugService = new \App\Core\User\Services\UserSlugService();

        User::query()
            ->whereNull('slug')
            ->orderBy('id')
            ->chunk(100, function ($users) use ($userSlugService) {
                # simple progress :)
                echo "-";
                foreach ($users as $user) {
                    $user->update([
                        'slug' => $userSlugService->make($user),
                    ]);
                }
            });

        if (
            User::query()
            ->whereNull('slug')
            ->exists()
        ) {
            return $this->up();
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
