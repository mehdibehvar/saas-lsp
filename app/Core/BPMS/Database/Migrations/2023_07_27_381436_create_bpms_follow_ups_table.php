<?php

namespace BPM\Database\Migrations;

use App\Core\BPMS\Enums\FollowupChannel;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Enums\TaskSource;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up()
    {
        Schema::dropIfExists('bpms_subtasks');

        Schema::create('bpms_followups', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('created_by');
            $table->foreign('created_by')
                ->on('users')
                ->references('id')
                ->noActionOnDelete();

            $table->unsignedBigInteger('task_id');
            $table->foreign('task_id')
                ->on('bpms_tasks')
                ->references('id')
                ->noActionOnDelete();

            $table->unsignedBigInteger('current_state_id');
            $table->foreign('current_state_id')
                ->on('bpms_workflow_states')
                ->references('id')
                ->noActionOnDelete();

            $table->unsignedBigInteger('next_state_id')
                ->comment('اگر نبود همون مرحله فعلی');
            $table->foreign('next_state_id')
                ->on('bpms_workflow_states')
                ->references('id')
                ->noActionOnDelete();

            $table->unsignedBigInteger('refer_to_id')->nullable()
                ->comment('اگر نوع ارجاع بود اینجا آیدی مالک جدید تسک بشینه و در تسک هم مالک به روز شه');
            $table->foreign('refer_to_id')
                ->on('users')
                ->references('id')
                ->noActionOnDelete();

            $table->enum('type', array_column(FollowupType::cases(), 'value'));
            $table->enum('channel', array_column(FollowupChannel::cases(), 'value'));
            $table->json('payload')->nullable();

            $table->tinyInteger('success_probability')->nullable()
                ->comment(' از 1 تا 5 مقدار می گیره - 5 تا ایموجی از نا امید تا خیلی خوشحال');
            $table->text('result')->nullable();

            $table->timestamp('next_followup_date')->nullable()
                ->comment('هر وقت ست شد در تسک هم آپدیت شه');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bpms_followups');
    }
};
