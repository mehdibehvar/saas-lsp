<?php

use App\Modules\Gamification\Unit\Enums\UnitType;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up()
    {
        Schema::create('gamification_units', function (Blueprint $table) {
            $table->id();
            $table->enum('type', array_column(UnitType::cases(), 'value'));
            $table->string('name_en', 256)->index();
            $table->string('name_fa', 512);
            $table->string('icon_image', 512)->nullable()->comment('256x256');
            $table->string('icon_code', 4096)->nullable();
            $table->integer('price');
            $table->boolean('is_buyable')->default(false);
            $table->boolean('is_cashable')->default(false);
            $table->boolean('is_active')->default(false)->index();

            $table->json('payload')->nullable()
                ->comment('sound-effect,animation,..');
            $table->json('convert_conditions')->nullable()
                ->comment('{min:"50", max: "50", type: ["course","cash","..."] }');
            $table->json('transfer_conditions')->nullable()
                ->comment('{"can_transfer":0|1,... }');
            $table->json('access_for')->nullable()
                ->comment('roles array');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('gamification_units');
    }
};
