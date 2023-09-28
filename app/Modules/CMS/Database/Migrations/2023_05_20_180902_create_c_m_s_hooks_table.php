<?php

use App\Modules\CMS\Enums\HookStatus;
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
        Schema::create('cms_hooks', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 256)->unique()->index();
            $table->string('title_fa', 1024);
            $table->string('title_en', 1024);
            $table->text('description');
            $table->string('file', 1024);
            $table->string('banner', 1024);
            $table->json('persona_ids');
            $table->enum('status', array_column(HookStatus::cases(), 'value'));
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cms_hooks');
    }
};
