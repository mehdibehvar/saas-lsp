<?php

use App\Modules\Gamification\Gift\Enums\GiftAccessMode;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration{

    public function up()
    {
        Schema::create('gamification_gifts', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('organization_id')->nullable();
            $table->foreign('organization_id')
                ->on('organizations')
                ->references('id')
                ->onDelete('set null');

            $table->unsignedBigInteger('creator_id')->nullable();
            $table->foreign('creator_id')
                ->on('users')
                ->references('id')
                ->onDelete('cascade');

            $table->string('title', 1024);
            $table->text('description')->nullable();
            $table->integer('price_value');
            $table->enum('access_mode', array_column(GiftAccessMode::cases(), 'value'))->index();
            $table->enum(
                'gift_type',
                ['product', 'product_item', 'product_chapter', 'coupon', 'cash', 'physical', 'consult']
            )->index();
            $table->json('gift_meta')->nullable();

            $table->boolean('is_active')->default(0)->index();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('gamification_gifts');
    }
};
