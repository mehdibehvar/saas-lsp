<?php

namespace BPM\Database\Migrations;

use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Enums\TaskSource;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up()
    {
        Schema::table('bpms_tasks', function (Blueprint $table) {
            $table->unsignedBigInteger('owner_id')->nullable()->comment('مسئول تسک')->change();

            $table->integer('followup_count')->default(0)
                ->comment('تعداد پیگیری های انجام شده تاکنون')->change();


            $table->dropColumn('current_success_probability');
        });

        Schema::table('bpms_tasks', function (Blueprint $table) {
            $table->tinyInteger('current_success_probability')->nullable()
                ->comment('کانترکشی که از آخرین پیگیری میاد')->after('followup_count');
        });
    }

    public function down()
    {
        Schema::table('bpms_tasks', function (Blueprint $table) {
            $table->unsignedBigInteger('owner_id')->nullable()->comment('صاحب تسک')->change();

            $table->integer('followup_count')->nullable()
                ->comment('تعداد پیگیری های انجام شده تاکنون')->change();

            $table->dropColumn('current_success_probability');
        });

        Schema::table('bpms_tasks', function (Blueprint $table) {
            $table->boolean('current_success_probability')->nullable()
                ->comment('کانترکشی که از آخرین پیگیری میاد')->after('followup_count');
        });
    }
};
