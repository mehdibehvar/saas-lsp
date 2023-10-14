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
        $noAccess = \App\Core\Access\Entities\Role::query()
            ->whereIn('name_en', 'no_access')
            ->pluck('id')
            ->toArray();

        \App\Modules\HR\Shared\Entities\Position::query()
            ->whereNull('roles')
            ->orderBy('id')
            ->update([
                'roles' => $noAccess,
            ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
};
