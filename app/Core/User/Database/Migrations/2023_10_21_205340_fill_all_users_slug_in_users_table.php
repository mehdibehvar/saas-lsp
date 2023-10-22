<?php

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
            ->chunk(100, function ($users) use ($userSlugService) {
                foreach ($users as $user) {
                    $slug = $userSlugService->makeSlug($user);

                    $user->update([
                        'slug' => $slug,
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
