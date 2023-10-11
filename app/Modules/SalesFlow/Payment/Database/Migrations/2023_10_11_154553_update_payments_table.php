<?php

use App\Modules\SalesFlow\Payment\Enums\PaymentSourceDevice;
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
        $comment = PaymentSourceDevice::WEB->value.': '.PaymentSourceDevice::WEB->name.' , '.PaymentSourceDevice::APP->value.': '.PaymentSourceDevice::APP->name;
        Schema::table('salesflow_payments', function (Blueprint $table) use ($comment) {
            $table->string('redirect_url')->nullable()->after('ip');
            $table->renameColumn('authority', 'params');
            $table->tinyInteger('error_code')->nullable()->after('error_message');
            $table->tinyInteger('source_device')
                ->default(PaymentSourceDevice::WEB->value)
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
        Schema::table('salesflow_payments', function (Blueprint $table) {
            $table->dropColumn('redirect_url');
            $table->renameColumn('params', 'authority');
            $table->dropColumn('error_code');
            $table->dropColumn('source_device');
        });
    }
};
