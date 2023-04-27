<?php

use App\Modules\Marketing\PageEditor\Enums\MetaType;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration{
    public function up()
    {
        Schema::create('marketing_page_meta', function (Blueprint $table) {
            $table->id();

            $table->string('route_name', 128);
            $table->string('entity_type', 128)->nullable();
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->string('meta_key', 64);
            $table->unique(['route_name', 'entity_type', 'entity_id', 'meta_key'], 'marketing_page_meta_unique_key');

            $table->enum('meta_type', array_column(MetaType::cases(), 'value'));
            $table->json('meta_value');

            $table->unsignedBigInteger('created_by');
            $table->foreign('created_by')
                ->on('users')
                ->references('id')
                ->onDelete('no action');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('updated_by')
                ->on('users')
                ->references('id')
                ->onDelete('no action');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('marketing_page_meta');
    }
};
