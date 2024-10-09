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

use App\Core\BPMS\Enums\StateOrdinationType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::table('bpms_workflow_states')
            ->orderBy('id')
            ->chunk(
                20,
                static function ($states): void {
                    foreach ($states as $state) {
                        if (empty($state->allowed_owners)) {
                            continue;
                        }
                        $allowedOwners = json_decode($state->allowed_owners, true);
                        foreach ($allowedOwners as $allowedOwnerName) {
                            $positionId = DB::table('hr_positions')
                                ->where('name_en', '=', $allowedOwnerName)
                                ->first()
                                ?->id
                            ;
                            if (null === $positionId) {
                                continue;
                            }

                            DB::table('bpms_workflow_state_assignments')
                                ->insert(
                                    [
                                        'state_id'    => $state->id,
                                        'position_id' => $positionId,
                                        'type'        => StateOrdinationType::AllowedOwners->value,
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
        DB::table('bpms_workflow_states')
            ->orderBy('id')
            ->chunk(
                20,
                static function ($states): void {
                    foreach ($states as $state) {
                        $positionIds = DB::table('bpms_workflow_state_assignments')
                            ->where('type', '=', StateOrdinationType::AllowedOwners->value)
                            ->where('state_id', '=', $state->id)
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

                        DB::table('bpms_workflow_states')
                            ->where('id', '=', $state->id)
                            ->update(
                                [
                                    'allowed_owners' => json_encode($positionNames),
                                ]
                            )
                        ;
                    }
                }
            )
        ;
        DB::table('bpms_workflow_state_assignments')
            ->where('type', '=', StateOrdinationType::AllowedOwners->value)
            ->delete();
    }
};
