<?php

use App\Core\Access\Entities\Role;
use App\Core\Access\Enums\RoleLevel;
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
        $noAccess = Role::query()->firstOrCreate(['name_en' => 'no_access'], [
            'permissions' => [],
            'level' => RoleLevel::Reader,
        ]);

        \App\Modules\HR\Shared\Entities\Position::query()
            ->whereNull('roles')
            ->orwhereJsonLength('roles', '=', 0)
            ->orderBy('id')
            ->update([
                'roles' => [$noAccess->id],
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
