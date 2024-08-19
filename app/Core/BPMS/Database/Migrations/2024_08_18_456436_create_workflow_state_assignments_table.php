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

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        Schema::create('bpms_workflow_state_assignments', static function (Blueprint $table): void {
            $table->id();

            $table->unsignedBigInteger('workflow_id')
                ->nullable()
            ;
            $table->foreign('workflow_id')
                ->on('bpms_workflows')
                ->references('id')
                ->noActionOnDelete()
            ;
            $table->unsignedBigInteger('state_id')
                ->nullable()
            ;
            $table->foreign('state_id')
                ->on('bpms_workflow_states')
                ->references('id')
                ->noActionOnDelete()
            ;
            $table->unsignedBigInteger('user_id')
                ->nullable()
            ;
            $table->foreign('user_id')
                ->on('users')
                ->references('id')
                ->noActionOnDelete()
            ;
            $table->unsignedBigInteger('position_id')
                ->nullable()
            ;
            $table->foreign('position_id')
                ->on('hr_positions')
                ->references('id')
                ->cascadeOnDelete()
            ;

            $table->smallInteger('type')
                ->comment(
                    '1:مدیران فرایند, 2:ایجاد کنندگان مجاز'
                    . ', 3:دریافت کنندگان تسک, 4:ایمپورت کنندگان تسک'
                    . ', 5:مسئولان توزیع, 6:افراد مجاز مراحل فرایند'
                )
                ->index()
            ;

            $table->unique(
                [
                    'workflow_id',
                    'user_id',
                    'type',
                ],
                'user_workflow_unique'
            );
            $table->unique(
                [
                    'workflow_id',
                    'position_id',
                    'type',
                ],
                'position_workflow_unique'
            );

            $table->unique(
                [
                    'state_id',
                    'user_id',
                    'type',
                ],
                'user_state_unique'
            );
            $table->unique(
                [
                    'state_id',
                    'position_id',
                    'type',
                ],
                'position_state_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bpms_workflow_state_assignments');
    }
};
