<?php

use App\Core\Platform\Enums\SettingType;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('core_settings', function (Blueprint $table) {
            $table->id();
            $table->string('module', 256);
            $table->string('sub_module', 256)->nullable();
            $table->string('title', 256)->nullable();
            $table->enum('type', array_column(SettingType::cases(), 'value'));
            $table->json('payload')->nullable()->comment('{"is_ltr:false"}');
            $table->string('key', 64)->index();
            $table->text('value')->nullable();
            $table->json('options')->nullable();
            $table->text('description')->nullable();
            $table->json('meta')->nullable();
            $table->boolean('hidden')->default(false);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('core_settings');
    }
};
