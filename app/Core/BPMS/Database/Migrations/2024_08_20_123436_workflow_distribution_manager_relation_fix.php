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

use App\Core\BPMS\Enums\AssignmentType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class() extends Migration {
    public function up(): void
    {
        DB::table('bpms_workflows')
            ->orderBy('id')
            ->chunk(
                20,
                static function ($workflows): void {
                    foreach ($workflows as $workflow) {
                        $managerId = $workflow->distribution_manager_id;
                        if (empty($managerId)) {
                            continue;
                        }
                        DB::table('bpms_workflow_state_assignments')
                            ->insert(
                                [
                                    'workflow_id' => $workflow->id,
                                    'user_id'     => $managerId,
                                    'type'        => AssignmentType::WorkflowDistributionManagers->value,
                                ]
                            )
                        ;
                    }
                }
            )
        ;
    }

    public function down(): void
    {
        DB::table('bpms_workflow_state_assignments')
            ->where('type', '=', AssignmentType::WorkflowDistributionManagers->value)
            ->whereNotNull('workflow_id')
            ->whereNotNull('user_id')
            ->orderBy('id')
            ->chunk(
                20,
                static function ($results): void {
                    foreach ($results as $result) {
                        DB::table('bpms_workflows')
                            ->where('id', '=', $result->workflow_id)
                            ->update(
                                [
                                    'distribution_manager_id' => $result->user_id,
                                ]
                            )
                        ;
                    }
                }
            )
        ;

        DB::table('bpms_workflow_state_assignments')
            ->where('type', '=', AssignmentType::WorkflowDistributionManagers->value)
            ->delete()
        ;
    }
};
