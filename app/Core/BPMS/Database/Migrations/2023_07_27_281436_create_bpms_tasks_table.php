<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace BPM\Database\Migrations;

use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\TaskPriority;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        Schema::dropIfExists('bpms_tasks');

        Schema::create('bpms_tasks', static function (Blueprint $table): void {
            $table->id();

            $table->unsignedBigInteger('created_by')->nullable()->comment('ایجاد کننده تسک');
            $table->foreign('created_by')
                ->on('users')
                ->references('id')
                ->noActionOnDelete()
            ;

            $table->unsignedBigInteger('owner_id')->nullable()->comment('صاحب تسک');
            $table->foreign('owner_id')
                ->on('users')
                ->references('id')
                ->noActionOnDelete()
            ;

            $table->unsignedBigInteger('workflow_id')->nullable();
            $table->foreign('workflow_id')
                ->on('bpms_workflows')
                ->references('id')
                ->noActionOnDelete()
            ;

            $table->unsignedBigInteger('state_id')->nullable();
            $table->foreign('state_id')
                ->on('bpms_workflow_states')
                ->references('id')
                ->noActionOnDelete()
            ;

            // TODO: requires cron job (for updating user id)
            $table->unsignedBigInteger('user_id')->nullable()->comment('کاربر مربوط به تسک');
            $table->foreign('user_id')
                ->on('users')
                ->references('id')
                ->noActionOnDelete()
            ;

            // TODO: add a setting key: crm_communication_fields  (checkbox: user_id,mobile,email)
            // TODO: For notifications: if user_id existed task->user->mobile if not (task.mobile or task.email)
            $table->string('mobile', 16)->nullable();
            $table->string('email')->nullable();
            $table->string('full_name', 128)->nullable();

            $table->string('entity_type', 256)
                ->nullable()
            ;
            $table->unsignedBigInteger('entity_id')
                ->nullable()
            ;
            $table->index(['entity_type', 'entity_id'], 'auto_actions_entity_type_entity_id_index');

            $table->enum('current_state_position', array_column(StatePosition::cases(), 'value'))
                ->default(StatePosition::Start->value)
            ;
            $table->string('description', 512)->nullable();
            $table->enum('priority', array_column(TaskPriority::cases(), 'value'))
                ->default(TaskPriority::Medium->value)
            ;

            $table->json('failure_reasons')->nullable();
            $table->json('variable_values')->nullable()
                ->comment('مقادیر متغیرهای فرایند اینجا ذخیر میشه')
            ;
            $table->json('payload')->nullable()
                ->comment('[source:[manual, abandoned-cart, site, app, affiliate], source_description, awareness_method, ip]')
            ;

            $table->unsignedBigInteger('payment_id')->nullable()
                ->comment('در صورت پرداخت آیدی پرداخت ست بشه')
            ;
            $table->foreign('payment_id')
                ->on('salesflow_payments')
                ->references('id')
                ->noActionOnDelete()
            ;

            $table->timestamp('paid_at')->nullable()
                ->comment('در صورت پرداخت تاریخ ست بشه')
            ;
            $table->unsignedBigInteger('income')->nullable()
                ->comment('در صورت پرداخت مبلغ بدست آمده اینجا بشینه')
            ;

            $table->integer('seconds_to_done')->nullable()
                ->comment('از زمانی که تسک ساخته شد تا به یک مرحله پایانی رفت')
            ;
            $table->integer('followup_count')->nullable()
                ->comment('تعداد پیگیری های انجام شده تاکنون')
            ;
            $table->boolean('current_success_probability')->nullable()
                ->comment('کانترکشی که از آخرین پیگیری میاد')
            ;
            $table->timestamp('last_followup_date')->nullable();
            $table->timestamp('next_followup_date')->nullable();
            $table->timestamp('must_done_at')->nullable()
                ->comment('its a counter cache (created_at + task->workflow->max_duration)')
            ;
            $table->timestamp('finalized_at')->nullable()
                ->comment('زمانی که تسک به یک پوزیشن فاینال وارد شد')
            ;

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bpms_tasks');
    }
};
