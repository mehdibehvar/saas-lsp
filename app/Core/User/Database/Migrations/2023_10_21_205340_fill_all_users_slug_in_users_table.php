<?php

use App\Core\User\Entities\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use \App\Core\User\Services\UserSlugService;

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

         $userSlugService = new UserSlugService();

         DB::table('users')->whereNull('slug')->orderBy('id')->chunkById(100, function ($users){
                    # simple progress :)
                    echo "-";
                    foreach ($users as $user) {
                        $user->update([
                            'slug' => $userSlugService->make($user),
                        ]);
                    }
                });
        
        if (DB::table('users')
            ->whereNull('slug')
            ->exists()) {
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
