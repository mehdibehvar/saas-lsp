<?php

use App\Modules\Marketing\PageEditor\Enums\MetaType;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration{
    public function up()
    {
        Schema::create('marketing_page_meta_history', function (Blueprint $table) {
            $table->id();

            $table->string('route_name', 128);
            $table->string('entity_type', 128)->nullable();
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->string('meta_key', 64);

            $table->enum('meta_type', array_column(MetaType::cases(), 'value'));
            $table->json('meta_value');

            $table->unsignedBigInteger('created_by');
            $table->foreign('created_by')
                ->on('users')
                ->references('id')
                ->onDelete('no action');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('marketing_page_meta_history');
    }
};
