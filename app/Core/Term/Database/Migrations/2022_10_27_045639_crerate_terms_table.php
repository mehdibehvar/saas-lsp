<?php

use App\Core\Term\Enums\TermModule;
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
        Schema::create('core_terms', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['category', 'tag']);
            $table->string('slug', 256);
            $table->string('name_en', 256);
            $table->string('name_fa', 512);
            $table->json('related_keywords')->nullable();
            $table->text('content');
            $table->json('media')->nullable();
            $table->json('meta')->nullable();
            $table->integer('parent_id')->nullable();
            $table->enum('module', ['cms', 'lms', 'shop', 'OKBTopic', 'support']);
            $table->json('related')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent();
            $table->softDeletes();
            $table->unique(['type', 'slug', 'module']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('core_terms');
    }
};
