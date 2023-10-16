<?php

use App\Modules\SalesFlow\Cart\Enums\CartSourceDevice;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $comment = CartSourceDevice::WEB->value.': '.CartSourceDevice::WEB->name.' , '.CartSourceDevice::APP->value.': '.CartSourceDevice::APP->name;
        Schema::table('salesflow_carts', function (Blueprint $table) use ($comment) {
            $table->tinyInteger('source_device')
                ->default(CartSourceDevice::WEB->value)
                ->after('status')
                ->comment($comment);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('salesflow_carts', function (Blueprint $table) {
            $table->dropColumn('source_device');
        });
    }
};
