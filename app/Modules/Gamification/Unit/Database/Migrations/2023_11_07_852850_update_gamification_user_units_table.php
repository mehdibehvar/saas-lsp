<?php

use App\Modules\Gamification\Unit\Enums\UserUnitType;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up()
    {
        Schema::table('gamification_user_units', function (Blueprint $table) {
            $table->unsignedBigInteger('actor_id')
                ->nullable()
                ->comment('کاربری که باعث اختصاص واحد شده')
                ->change();
        });
    }

    public function down()
    {
        Schema::table('gamification_user_units', function (Blueprint $table) {
            $table->unsignedBigInteger('actor_id')
                ->comment('کاربری که باعث اختصاص واحد شده')
                ->change();
        });
    }
};
