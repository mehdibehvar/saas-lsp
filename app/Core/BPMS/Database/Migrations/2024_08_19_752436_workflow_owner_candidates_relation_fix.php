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
                        if (empty($workflow->distribution_plan)) {
                            continue;
                        }
                        $distributionPlan = json_decode($workflow->distribution_plan, true);
                        $ownerCandidates  = array_filter($distributionPlan['owner_candidates'] ?? []);
                        if (empty($ownerCandidates)) {
                            continue;
                        }
                        $data = [];
                        foreach ($ownerCandidates as $ownerId) {
                            $data[] = [
                                'workflow_id' => $workflow->id,
                                'user_id'     => $ownerId,
                                'type'        => AssignmentType::WorkflowOwnerCandidates->value,
                            ];
                        }
                        DB::table('bpms_workflow_state_assignments')
                            ->insert($data)
                        ;
                        unset($distributionPlan['owner_candidates']);
                        DB::table('bpms_workflows')
                            ->where('id', '=', $workflow->id)
                            ->update(
                                [
                                    'distribution_plan' => json_encode($distributionPlan),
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
        DB::table('bpms_workflows')
            ->orderBy('id')
            ->chunk(
                20,
                static function ($workflows): void {
                    foreach ($workflows as $workflow) {
                        $ownerIds = DB::table('bpms_workflow_state_assignments')
                            ->where('type', '=', AssignmentType::WorkflowOwnerCandidates->value)
                            ->where('workflow_id', '=', $workflow->id)
                            ->whereNotNull('user_id')
                            ->get(['user_id'])
                            ->pluck('user_id')
                            ->toArray()
                        ;
                        $distributionPlan                     = json_decode($workflow->distribution_plan, true);
                        $distributionPlan['owner_candidates'] = $ownerIds;

                        if (empty($distributionPlan)) {
                            continue;
                        }

                        DB::table('bpms_workflows')
                            ->where('id', '=', $workflow->id)
                            ->update(
                                [
                                    'distribution_plan' => json_encode($distributionPlan),
                                ]
                            )
                        ;
                    }
                }
            )
        ;

        DB::table('bpms_workflow_state_assignments')
            ->where('type', '=', AssignmentType::WorkflowOwnerCandidates->value)
            ->delete()
        ;
    }
};
