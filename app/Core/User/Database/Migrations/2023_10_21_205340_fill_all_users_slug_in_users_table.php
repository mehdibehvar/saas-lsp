<?php

ini_set('memory_limit', '-1');
ini_set('max_execution_time', '0');

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $userSlugService = new \App\Core\User\Services\UserSlugService();

        \App\Core\User\Entities\User::query()
            ->whereNull('slug')
            ->orderBy('id')
            ->chunk(1000, function ($users) use ($userSlugService) {
                foreach ($users as $user) {
                    $user->update([
                        'slug' => $userSlugService->makeSlug($user),
                    ]);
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
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
