<?php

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
        Schema::table('lms_products', function (Blueprint $table) {
            $table->boolean('dont_list')->after('is_on_sale')->default(false)
                ->comment('اگر تاگل "عدم نمایش در سایت" فعال باشد:محصول در لیست محصولات نمایش داده نمی‌شود.لندینگ برای کاربران عادی، کارمندان سازمان و کاربران غیر لاگین خطای 404 می‌دهد.لندینگ برای کاربران داخلی سازمان نمایش داده می‌شود.');
            $table->string('custom_landing')->after('creator_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('lms_products', function (Blueprint $table) {
            $table->dropColumn(['dont_list', 'custom_landing']);
        });
    }
};
