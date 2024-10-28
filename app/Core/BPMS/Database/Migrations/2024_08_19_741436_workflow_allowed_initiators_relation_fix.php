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

use App\Core\BPMS\Enums\WorkflowOrdinationType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::table('bpms_workflows')
            ->orderBy('id')
            ->chunk(
                20,
                static function ($workflows): void {
                    foreach ($workflows as $workflow) {
                        $allowedInitiators = null !== $workflow->allowed_initiators
                            ? json_decode($workflow->allowed_initiators, true)
                            : [];
                        foreach ($allowedInitiators as $positionName) {
                            $positionId = DB::table('hr_positions')
                                ->where('name_en', '=', $positionName)
                                ->first()
                                ?->id
                            ;
                            if (null === $positionId) {
                                continue;
                            }

                            DB::table('bpms_workflow_state_assignments')
                                ->insert(
                                    [
                                        'workflow_id' => $workflow->id,
                                        'position_id' => $positionId,
                                        'type'        => WorkflowOrdinationType::AllowedInitiators->value,
                                    ]
                                )
                            ;
                        }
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
                        $positionIds = DB::table('bpms_workflow_state_assignments')
                            ->where('type', '=', WorkflowOrdinationType::AllowedInitiators->value)
                            ->where('workflow_id', '=', $workflow->id)
                            ->whereNotNull('position_id')
                            ->get(['position_id'])
                            ->pluck('position_id')
                            ->toArray()
                        ;
                        $positionNames = DB::table('hr_positions')
                            ->whereIn('id', $positionIds)
                            ->get(['name_en'])
                            ->pluck('name_en')
                            ->toArray()
                        ;

                        if (empty($positionNames)) {
                            continue;
                        }
                        DB::table('bpms_workflows')
                            ->where('id', '=', $workflow->id)
                            ->update(
                                [
                                    'allowed_initiators' => json_encode($positionNames),
                                ]
                            )
                        ;
                    }
                }
            )
        ;
        DB::table('bpms_workflow_state_assignments')
            ->where('type', '=', WorkflowOrdinationType::AllowedInitiators->value)
            ->delete();
    }
};
