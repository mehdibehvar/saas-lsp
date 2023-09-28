<?php

use App\Core\Platform\Enums\ThemeMode;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration{

    public function up()
    {
        Schema::create('core_themes', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('created_by');
            $table->foreign('created_by')
                ->on('users')
                ->references('id')
                ->noActionOnDelete();

            $table->enum('mode', array_column(ThemeMode::cases(), 'value'))->index();
            $table->string('name_en', 256);
            $table->string('name_fa', 512);
            $table->json('variables');
            $table->text('rendered_css')->nullable();
            $table->boolean('is_current')->default(0);
            $table->integer('version')->default(1);

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('core_themes');
    }
};
